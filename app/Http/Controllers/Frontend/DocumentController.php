<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Models\DocumentTemplate;
use App\Models\DocumentRequest;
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
        
        return view('frontend.documents.request-criminal-record', compact('template', 'user', 'canPay', 'savedPhoto', 'instructions', 'card', 'fee'));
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
        ]);
        
        // Always use saved profile photo - no need to upload
        $validated['use_saved_photo'] = true;

        // Always use profile photo - get the path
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
        return DB::transaction(function () use ($user, $template, $photoPath, $verificationResult, $validated, $fee) {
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
                    'location' => $user->governorate ?? 'جونية',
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
                    ->with('success', 'Your Criminal Record Certificate request has been submitted successfully. Process Code: ' . $processCode . '. Remaining balance: $' . number_format($paymentResult['remaining_balance'] ?? 0, 2));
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

        $documentRequest->load(['template', 'workflowSteps', 'user']);

        return view('frontend.documents.show', compact('documentRequest'));
    }
}

