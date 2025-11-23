<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Models\DocumentTemplate;
use App\Models\DocumentRequest;
use App\Models\PrintedDocument;
use App\Services\WorkflowService;
use App\Services\PhotoVerificationService;
use App\Services\PaymentService;
use App\Services\FaceRecognitionService;
use App\Models\UserFaceImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DocumentController extends FrontendController
{
    protected $workflowService;
    protected $photoVerificationService;
    protected $paymentService;
    protected $faceRecognitionService;

    public function __construct(
        WorkflowService $workflowService,
        PhotoVerificationService $photoVerificationService,
        PaymentService $paymentService,
        FaceRecognitionService $faceRecognitionService
    ) {
        $this->workflowService = $workflowService;
        $this->photoVerificationService = $photoVerificationService;
        $this->paymentService = $paymentService;
        $this->faceRecognitionService = $faceRecognitionService;
    }

    /**
     * Show document request form.
     */
    public function request()
    {
        $templates = DocumentTemplate::where('is_active', true)->get();
        return view('frontend.documents.request', compact('templates'));
    }

    /**
     * Show Criminal Record Certificate request form.
     */
    public function requestCriminalRecord()
    {
        $template = DocumentTemplate::where('slug', 'criminal-record-certificate')->firstOrFail();
        $user = Auth::user();
        $familyMembers = $user->familyMembers()->orderBy('name')->get();
        
        // Get user's profile photo (preferred) or face_image
        $savedPhoto = null;
        
        // Try profile_photo first (from profile section)
        if ($user->profile_photo) {
            if (str_starts_with($user->profile_photo, 'data:image')) {
                $savedPhoto = $user->profile_photo;
            } elseif (Storage::disk('public')->exists($user->profile_photo)) {
                $imageData = Storage::disk('public')->get($user->profile_photo);
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            } elseif (file_exists(storage_path('app/public/' . $user->profile_photo))) {
                $imageData = file_get_contents(storage_path('app/public/' . $user->profile_photo));
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }
        
        // If no profile_photo, try face_image
        if (!$savedPhoto && $user->face_image) {
            if (str_starts_with($user->face_image, 'data:image')) {
                $savedPhoto = $user->face_image;
            } elseif (Storage::disk('public')->exists($user->face_image)) {
                $imageData = Storage::disk('public')->get($user->face_image);
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            } elseif (file_exists(storage_path('app/public/' . $user->face_image))) {
                $imageData = file_get_contents(storage_path('app/public/' . $user->face_image));
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }
        
        // If still no photo, try image field (ID card photo)
        if (!$savedPhoto && $user->image) {
            if (str_starts_with($user->image, 'data:image')) {
                $savedPhoto = $user->image;
            } elseif (Storage::disk('public')->exists($user->image)) {
                $imageData = Storage::disk('public')->get($user->image);
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            } elseif (file_exists(storage_path('app/public/' . $user->image))) {
                $imageData = file_get_contents(storage_path('app/public/' . $user->image));
                $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
            }
        }
        
        // If still no photo, try faceImages relationship
        if (!$savedPhoto) {
            $faceImage = $user->faceImages()->latest()->first();
            if ($faceImage && $faceImage->image_path) {
                if (Storage::disk('public')->exists($faceImage->image_path)) {
                    $imageData = Storage::disk('public')->get($faceImage->image_path);
                    $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
                } elseif (file_exists(storage_path('app/public/' . $faceImage->image_path))) {
                    $imageData = file_get_contents(storage_path('app/public/' . $faceImage->image_path));
                    $savedPhoto = 'data:image/jpeg;base64,' . base64_encode($imageData);
                }
            }
        }
        
        // Check if user has a card for payment
        $card = $user->card;
        $fee = $this->paymentService->getDocumentFee('criminal_record');
        $canPay = $card ? $this->paymentService->canPay($user, $fee) : ['can_pay' => false];
        
        // Instructions data
        $instructions = [
            'fee' => $fee,
            'currency' => 'USD',
            'requirements' => [
                'Valid ID card',
                'Profile photo verification',
                'Active digital card with sufficient balance',
            ],
            'approximate_time' => '5-7 business days',
        ];
        
        // Prepare family members data for JavaScript
        $familyMembersData = $familyMembers->map(function($member) {
            return [
                'id' => $member->id,
                'name' => $member->name,
                'surname' => $member->surname ?? '',
                'id_number' => $member->id_number ?? '',
                'governorate' => $member->governorate ?? '',
            ];
        })->values();
        
        return view('frontend.documents.request-criminal-record', compact('template', 'user', 'canPay', 'savedPhoto', 'instructions', 'card', 'fee', 'familyMembers', 'familyMembersData'));
    }

    /**
     * Store Criminal Record Certificate request.
     */
    public function storeCriminalRecord(Request $request)
    {
        $user = Auth::user();
        $template = DocumentTemplate::where('slug', 'criminal-record-certificate')->firstOrFail();

        $validated = $request->validate([
            'payment_type' => 'required|in:online',
            'family_member_id' => 'nullable|exists:family_members,id',
        ]);
        
        // Get the person for whom the document is requested (user or family member)
        $requestedFor = $user;
        $familyMember = null;
        if ($validated['family_member_id'] ?? null) {
            $familyMember = $user->familyMembers()->findOrFail($validated['family_member_id']);
            $requestedFor = $familyMember; // Use family member data
        }
        
        // Always use saved profile photo - no need to upload
        $validated['use_saved_photo'] = true;

        // Always use profile photo - get the path (from user, not family member - family members don't have photos)
        $photoPath = null;
        $verificationResult = null;
        
        // Try profile_photo first
        if ($user->profile_photo) {
            if (!str_starts_with($user->profile_photo, 'data:image')) {
                $photoPath = $user->profile_photo;
            }
        }
        
        // If no profile_photo, try face_image
        if (!$photoPath && $user->face_image) {
            if (!str_starts_with($user->face_image, 'data:image')) {
                $photoPath = $user->face_image;
            }
        }
        
        // If still no photo, try faceImages relationship
        if (!$photoPath) {
            $faceImage = $user->faceImages()->latest()->first();
            if ($faceImage && $faceImage->image_path) {
                $photoPath = $faceImage->image_path;
            }
        }
        
        if (!$photoPath) {
            return back()->withErrors([
                'photo' => 'No profile photo found. Please upload a profile photo in your profile section first.',
            ])->withInput();
        }
        
        $verificationResult = [
            'verified' => true,
            'confidence' => 1.0,
            'message' => 'Using profile photo from your account.',
        ];

        $fee = $this->paymentService->getDocumentFee('criminal_record');
        
        // Use database transaction to ensure atomicity
        return DB::transaction(function () use ($user, $template, $photoPath, $verificationResult, $validated, $fee, $requestedFor, $familyMember) {
            // Check for duplicate request (prevent double submission)
            $recentRequest = DocumentRequest::where('user_id', $user->id)
                ->where('document_template_id', $template->id)
                ->where('payment_status', 'completed')
                ->where('created_at', '>=', now()->subMinutes(5))
                ->first();
            
            if ($recentRequest) {
                Log::warning('Duplicate document request detected', [
                    'user_id' => $user->id,
                    'existing_request_id' => $recentRequest->id,
                ]);
                return back()->withErrors([
                    'error' => 'A request was recently submitted. Please check your document history.',
                ])->withInput();
            }

            // Process payment
            $paymentResult = $this->paymentService->processDocumentPayment($user, $fee);

            if (!$paymentResult['success']) {
                return back()->withErrors([
                    'payment' => $paymentResult['message'],
                ])->withInput();
            }

            try {
                // Create document request
                $requestNumber = $user->getNextRequestNumber($template->id);
                $processCode = DocumentRequest::generateProcessCode();

                $documentRequest = DocumentRequest::create([
                    'user_id' => $user->id,
                    'document_template_id' => $template->id,
                    'location' => $requestedFor->governorate ?? $user->governorate ?? 'جونية',
                    'request_number' => $requestNumber,
                    'process_code' => $processCode,
                    'photo_path' => $photoPath,
                    'photo_verified' => true,
                    'payment_status' => 'completed',
                    'payment_amount' => $fee,
                    'payment_completed_at' => now(),
                    'status' => 'pending',
                    'data' => [
                        'verification_confidence' => $verificationResult['confidence'] ?? 1.0,
                        'payment_type' => $validated['payment_type'],
                        'used_profile_photo' => true,
                        'photo_source' => $user->profile_photo ? 'profile_photo' : ($user->face_image ? 'face_image' : 'faceImages'),
                        'family_member_id' => $familyMember?->id,
                        'requested_for_name' => $familyMember ? $familyMember->full_name : $user->name,
                        'requested_for_id_number' => $familyMember?->id_number ?? $user->id_number,
                    ],
                ]);

                // Initialize workflow
                $this->workflowService->initializeCriminalRecordWorkflow($documentRequest);

                Log::info('Criminal Record Certificate request created', [
                    'document_request_id' => $documentRequest->id,
                    'user_id' => $user->id,
                    'process_code' => $processCode,
                    'payment_amount' => $fee,
                    'remaining_balance' => $paymentResult['remaining_balance'] ?? 0,
                ]);

                return redirect()->route('frontend.documents.history')
                    ->with('success', __('common.request_submitted_successfully') . ' ' . __('common.process_code') . ': ' . $processCode . '. ' . __('common.balance') . ': $' . number_format($paymentResult['remaining_balance'] ?? 0, 2));
            } catch (\Exception $e) {
                Log::error('Error creating document request - refunding payment', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'user_id' => $user->id,
                    'fee' => $fee,
                ]);

                // Refund payment if document creation fails
                $card = $user->card;
                if ($card) {
                    $card->add($fee);
                    Log::info('Payment refunded due to document creation failure', [
                        'user_id' => $user->id,
                        'refunded_amount' => $fee,
                        'new_balance' => $card->amount,
                    ]);
                }

                // Throw exception to rollback transaction
                throw $e;
            }
        });
    }

    /**
     * Store document request (generic).
     */
    public function store(Request $request)
    {
        // TODO: Implement generic document request storage
        return redirect()->route('frontend.documents.history')->with('success', 'Document request submitted successfully');
    }

    /**
     * Display document history.
     */
    public function history()
    {
        $user = Auth::user();
        $documents = DocumentRequest::where('user_id', $user->id)
            ->with(['template', 'workflowSteps'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.documents.history', compact('documents'));
    }

    /**
     * Show document details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        // Ensure user can only view their own documents
        if ($documentRequest->user_id !== Auth::id()) {
            abort(403);
        }

        // Reload workflow steps to ensure we have the latest status
        $documentRequest->load(['template', 'workflowSteps' => function($query) {
            $query->orderBy('step_order');
        }, 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser', 'user']);

        // Refresh the relationship to ensure we have the latest data
        $documentRequest->refresh();

        return view('frontend.documents.show', compact('documentRequest'));
    }

    /**
     * Print the finalized document.
     */
    public function print(DocumentRequest $documentRequest)
    {
        // Ensure user can only print their own documents
        if ($documentRequest->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow printing if document is ready for collection
        if ($documentRequest->status !== 'ready_for_collection') {
            return redirect()->route('frontend.documents.show', $documentRequest)
                ->with('error', 'Document is not ready for printing yet.');
        }

        $documentRequest->load(['template', 'user', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser']);

        if (!$documentRequest->template) {
            return redirect()->route('frontend.documents.show', $documentRequest)
                ->with('error', 'Document template not found.');
        }

        // Process template with user data
        $htmlContent = $this->processDocumentTemplate($documentRequest->template, $documentRequest->user, $documentRequest);

        return view('frontend.documents.print', [
            'html' => $htmlContent,
            'css' => $documentRequest->template->css_content,
            'documentRequest' => $documentRequest,
        ]);
    }

    /**
     * Save printed document as PNG image.
     */
    public function savePrintedDocument(Request $request, DocumentRequest $documentRequest)
    {
        // Ensure user can only save their own documents
        if ($documentRequest->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow saving if document is ready for collection
        if ($documentRequest->status !== 'ready_for_collection') {
            return response()->json([
                'success' => false,
                'message' => 'Document is not ready for printing yet.',
            ], 400);
        }

        $validated = $request->validate([
            'image_data' => 'required|string', // Base64 encoded image
        ]);

        try {
            // Decode base64 image
            $imageData = $validated['image_data'];
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif, etc.
                
                if (!in_array($type, ['png', 'jpg', 'jpeg'])) {
                    $type = 'png';
                }
            } else {
                $type = 'png';
            }
            
            $imageData = base64_decode($imageData);
            
            if ($imageData === false) {
                throw new \Exception('Invalid image data');
            }

            // Generate filename
            $filename = 'printed_documents/' . $documentRequest->process_code . '_' . time() . '.png';
            
            // Save image to storage
            Storage::disk('public')->put($filename, $imageData);

            // Create or update printed document record
            $printedDocument = PrintedDocument::updateOrCreate(
                [
                    'document_request_id' => $documentRequest->id,
                ],
                [
                    'process_code' => $documentRequest->process_code,
                    'reference_number' => $documentRequest->reference_number,
                    'image_path' => $filename,
                    'ready_to_print' => true,
                ]
            );

            Log::info('Printed document saved', [
                'document_request_id' => $documentRequest->id,
                'process_code' => $documentRequest->process_code,
                'image_path' => $filename,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document saved successfully.',
                'printed_document_id' => $printedDocument->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to save printed document', [
                'document_request_id' => $documentRequest->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save document: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process document template with user data (similar to DocumentTemplateController)
     */
    private function processDocumentTemplate($template, $user, $documentRequest)
    {
        $htmlContent = $template->html_content;

        // Process logo with proper sizing
        if ($template->logo_path) {
            $logoUrl = asset('storage/' . $template->logo_path);
            $logoWidth = $template->logo_width ?? 200;
            $logoMaxHeight = $template->logo_max_height ?? 250;
            
            // Create logo image with inline styles for proper sizing
            $logoImg = '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES) . '" alt="قوى الأمن الداخلي" class="logo-image" style="width: ' . $logoWidth . 'px; max-height: ' . $logoMaxHeight . 'px; height: auto; object-fit: contain; display: block;">';
            
            $startPos = strpos($htmlContent, '<div class="header-logo">');
            if ($startPos !== false) {
                $endPos = strpos($htmlContent, '</div>', $startPos);
                if ($endPos !== false) {
                    $htmlContent = substr_replace($htmlContent, $logoImg, $startPos + strlen('<div class="header-logo">'), $endPos - $startPos - strlen('<div class="header-logo">'));
                }
            }
        }

        // Get location
        $location = $documentRequest->location ?? 'جونية';
        
        // Get request number and convert to Arabic
        $requestNumber = $documentRequest->request_number ?? 1;
        $arabicNumber = $this->numberToArabic($requestNumber);
        $numberText = $this->numberToArabicText($requestNumber);
        
        // Replace document number placeholders first
        $htmlContent = str_replace('{{document_number_arabic}}', $arabicNumber, $htmlContent);
        $htmlContent = str_replace('{{document_number_text}}', $numberText, $htmlContent);
        $htmlContent = str_replace('{{issue_location}}', $location, $htmlContent);

        // Get criminal records
        $criminalRecords = $user->criminalRecords()->orderBy('judgment_date', 'desc')->get();
        $hasCriminalRecords = $criminalRecords->isNotEmpty();

        // Replace criminal records section
        $tbodyStart = strpos($htmlContent, '<tbody>');
        $tbodyEnd = strpos($htmlContent, '</tbody>', $tbodyStart);

        if ($tbodyStart !== false && $tbodyEnd !== false) {
            $beforeTbody = substr($htmlContent, 0, $tbodyStart + strlen('<tbody>'));
            $afterTbody = substr($htmlContent, $tbodyEnd);

            if ($hasCriminalRecords) {
                $recordsHtml = '';
                foreach ($criminalRecords as $record) {
                    $recordsHtml .= '<tr>';
                    $recordsHtml .= '<td>' . htmlspecialchars($record->judgment_date->format('Y-m-d'), ENT_QUOTES) . '</td>';
                    $recordsHtml .= '<td>' . htmlspecialchars($record->court_name, ENT_QUOTES) . '</td>';
                    $recordsHtml .= '<td>' . htmlspecialchars($record->crime_type_and_sentence, ENT_QUOTES) . '</td>';
                    $recordsHtml .= '</tr>';
                }
                $htmlContent = $beforeTbody . $recordsHtml . $afterTbody;
            } else {
                $noRecordHtml = '<tr><td colspan="3" class="no-record"><div class="no-record-text">لا حكم عليه</div></td></tr>';
                $htmlContent = $beforeTbody . $noRecordHtml . $afterTbody;
            }

            // Clean up conditional syntax
            $htmlContent = preg_replace('/\{\{#if has_criminal_records\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/if\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{#each criminal_records\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/each\}\}/', '', $htmlContent);
        }

        // Format dates in Arabic format (d-m-Y)
        $dateOfBirth = $user->date_of_birth ? $user->date_of_birth->format('d-m-Y') : '';
        $issueDate = $this->getIssueDate($documentRequest);
        $issueDateFormatted = $issueDate ? \Carbon\Carbon::parse($issueDate)->format('d-m-Y') : now()->format('d-m-Y');
        $requestDate = $documentRequest->created_at->format('d-m-Y');
        
        // Get officer names from workflow steps
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        $officerName = $adminStep && $adminStep->completedByUser ? $adminStep->completedByUser->name : 'أمين الخدمة';
        
        // Get office head name (from head of division step)
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        $officeHead = $headStep && $headStep->completedByUser ? $headStep->completedByUser->name : 'رئيس المكتب';

        // Replace placeholders
        $replacements = [
            '{{name}}' => $user->name ?? '',
            '{{father_name}}' => $user->father_name ?? '',
            '{{mother_name}}' => $user->mother_name ?? '',
            '{{date_of_birth}}' => $dateOfBirth,
            '{{place_of_birth}}' => $user->place_of_birth ?? '',
            '{{registration_number}}' => $user->registration_number ?? '',
            '{{registration_place}}' => $user->neighborhood ?? '',
            '{{gender}}' => $user->gender ?? '',
            '{{nationality}}' => 'لبناني',
            '{{issue_date}}' => $issueDateFormatted,
            '{{request_date}}' => $requestDate,
            '{{request_location}}' => $location,
            '{{reference_number}}' => $documentRequest->reference_number ?? $documentRequest->process_code,
            '{{document_number}}' => $documentRequest->reference_number ?? $documentRequest->process_code,
            '{{officer_name}}' => $officerName,
            '{{office_head}}' => $officeHead,
        ];

        foreach ($replacements as $placeholder => $value) {
            $htmlContent = str_replace($placeholder, $value, $htmlContent);
        }

        // Replace data from document request if available
        if ($documentRequest->data) {
            foreach ($documentRequest->data as $key => $value) {
                $htmlContent = str_replace('{{' . $key . '}}', $value, $htmlContent);
            }
        }

        return $htmlContent;
    }

    /**
     * Get the issue date from secretary step completion or document completion
     */
    private function getIssueDate($documentRequest)
    {
        $secretaryStep = $documentRequest->workflowSteps()->where('step_name', 'secretary')->first();
        if ($secretaryStep && $secretaryStep->completed_at) {
            return $secretaryStep->completed_at->format('Y-m-d');
        }
        if ($documentRequest->completed_at) {
            return $documentRequest->completed_at->format('Y-m-d');
        }
        return now()->format('Y-m-d');
    }

    /**
     * Convert number to Arabic numerals
     */
    private function numberToArabic($number)
    {
        $arabicNumerals = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $digits = str_split((string)$number);
        $result = '';
        foreach ($digits as $digit) {
            $result .= $arabicNumerals[(int)$digit];
        }
        return $result;
    }

    /**
     * Convert number to Arabic text representation
     */
    private function numberToArabicText($number)
    {
        $ones = ['', 'واحد', 'اثنان', 'ثلاثة', 'أربعة', 'خمسة', 'ستة', 'سبعة', 'ثمانية', 'تسعة'];
        $tens = ['', 'عشرة', 'عشرون', 'ثلاثون', 'أربعون', 'خمسون', 'ستون', 'سبعون', 'ثمانون', 'تسعون'];
        $hundreds = ['', 'مائة', 'مائتان', 'ثلاثمائة', 'أربعمائة', 'خمسمائة', 'ستمائة', 'سبعمائة', 'ثمانمائة', 'تسعمائة'];
        
        if ($number == 0) return 'صفر';
        if ($number < 10) return $ones[$number];
        if ($number < 100) {
            $ten = floor($number / 10);
            $one = $number % 10;
            if ($one == 0) return $tens[$ten];
            if ($ten == 1) return $ones[$one] . ' عشر';
            return $ones[$one] . ' و' . $tens[$ten];
        }
        if ($number < 1000) {
            $hundred = floor($number / 100);
            $remainder = $number % 100;
            $result = $hundreds[$hundred];
            if ($remainder > 0) {
                $result .= ' و' . $this->numberToArabicText($remainder);
            }
            return $result;
        }
        
        // For larger numbers, return Arabic numerals as fallback
        return $this->numberToArabic($number);
    }
}

