<?php

namespace App\Http\Controllers\Admin\Workflow;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\PrintedDocument;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SecretaryController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Show pending requests for Secretary.
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        // Only show requests that have been approved by both Administrative Officer AND Head of Division
        // AND are now at the Secretary step (not yet finalized)
        $requests = DocumentRequest::whereHas('workflowSteps', function ($query) {
                // Administrative Officer step must be approved
                $query->where('step_name', 'administrative_officer')
                    ->where('status', 'approved');
            })
            ->whereHas('workflowSteps', function ($query) {
                // Head of Division step must be approved
                $query->where('step_name', 'head_of_division')
                    ->where('status', 'approved');
            })
            ->whereHas('workflowSteps', function ($query) {
                // Secretary step must be pending or in_progress (not approved/completed)
                $query->where('step_name', 'secretary')
                    ->where('assigned_to_position', 'secretary')
                    ->where(function ($q) {
                        $q->where('status', 'pending')
                          ->orWhere('status', 'in_progress');
                    });
            })
            ->where('status', '!=', 'ready_for_collection') // Exclude already finalized documents
            ->with(['user', 'template', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get finalized documents (history)
        $finalizedRequests = DocumentRequest::whereHas('workflowSteps', function ($query) {
                // Secretary step must be approved/completed
                $query->where('step_name', 'secretary')
                    ->where('status', 'approved');
            })
            ->where('status', 'ready_for_collection')
            ->with(['user', 'template', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser'])
            ->orderBy('updated_at', 'desc')
            ->limit(20) // Show last 20 finalized documents
            ->get();

        return view('admin.workflow.secretary.index', compact('requests', 'finalizedRequests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        // Verify Administrative Officer has approved this request
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        if (!$adminStep || $adminStep->status !== 'approved') {
            abort(403, 'This request has not been approved by an Administrative Officer yet.');
        }

        // Verify Head of Division has approved this request
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        if (!$headStep || $headStep->status !== 'approved') {
            abort(403, 'This request has not been approved by Head of Division yet.');
        }

        // Verify this request is at the Secretary step
        $secretaryStep = $documentRequest->workflowSteps()->where('step_name', 'secretary')->first();
        if (!$secretaryStep || !in_array($secretaryStep->status, ['pending', 'in_progress'])) {
            abort(403, 'This request is not currently at the Secretary step.');
        }

        $documentRequest->load([
            'user', 
            'template', 
            'workflowSteps.completedByUser',  // Load the user who completed each step
            'workflowSteps.assignedToUser',   // Load the user assigned to each step
            'user.criminalRecords'
        ]);
        $currentStep = $documentRequest->currentWorkflowStep();
        $criminalRecords = $documentRequest->user->criminalRecords ?? collect([]);

        return view('admin.workflow.secretary.show', compact('documentRequest', 'currentStep', 'criminalRecords'));
    }

    /**
     * Generate and finalize the document.
     */
    public function finalize(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to finalize this request.');
        }

        // Verify both Administrative Officer and Head of Division have approved
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        
        if (!$adminStep || $adminStep->status !== 'approved') {
            return back()->withErrors(['error' => 'This request must be approved by an Administrative Officer first.']);
        }
        
        if (!$headStep || $headStep->status !== 'approved') {
            return back()->withErrors(['error' => 'This request must be approved by Head of Division first.']);
        }

        // Generate reference number if not exists
        if (!$documentRequest->reference_number) {
            $documentRequest->reference_number = DocumentRequest::generateReferenceNumber();
        }

        // Get the secretary step
        $secretaryStep = $documentRequest->workflowSteps()->where('step_name', 'secretary')->first();
        
        if (!$secretaryStep) {
            return back()->withErrors(['error' => 'Secretary workflow step not found.']);
        }

        // Ensure secretary step is started if not already
        if (!$secretaryStep->assigned_to_user_id || $secretaryStep->status === 'pending') {
            $secretaryStep->markAsStarted(Auth::id());
            // Refresh to get updated values
            $secretaryStep->refresh();
        }

        // Mark secretary step as approved/completed - EXPLICITLY set status to 'approved'
        $secretaryStep->markAsApproved(Auth::id(), $validated['notes'] ?? null);
        
        // Double-check: Explicitly ensure status is 'approved' (in case of any issues)
        if ($secretaryStep->status !== 'approved') {
            $secretaryStep->status = 'approved';
            $secretaryStep->completed_at = now();
            $secretaryStep->completed_by_user_id = Auth::id();
            $secretaryStep->save();
        }
        
        // Final safeguard: Direct database update to ensure status is definitely 'approved'
        $updateData = [
            'status' => 'approved',
            'completed_at' => now(),
            'completed_by_user_id' => Auth::id(),
            'updated_at' => now(),
        ];
        
        // Preserve notes if they were set
        if (!empty($validated['notes'])) {
            $updateData['notes'] = $validated['notes'];
        }
        
        \DB::table('workflow_steps')
            ->where('id', $secretaryStep->id)
            ->update($updateData);
        
        // Refresh to ensure the step is saved and verify
        $secretaryStep->refresh();
        
        // Final verification that status is approved
        if ($secretaryStep->status !== 'approved') {
            Log::error('Secretary step status not set to approved after finalization', [
                'step_id' => $secretaryStep->id,
                'current_status' => $secretaryStep->status,
                'document_request_id' => $documentRequest->id,
            ]);
            return back()->withErrors(['error' => 'Failed to mark secretary step as approved. Please try again.']);
        }

        // Mark document request as ready for collection
        $documentRequest->update([
            'issued_by_user_id' => Auth::id(),
            'status' => 'ready_for_collection',
            'current_step' => null, // No more steps
            'completed_at' => now(),
        ]);

        // Refresh document request to clear any cached relationships
        $documentRequest->refresh();

        Log::info('Secretary step marked as approved', [
            'step_id' => $secretaryStep->id,
            'status' => $secretaryStep->status,
            'completed_at' => $secretaryStep->completed_at,
            'completed_by_user_id' => $secretaryStep->completed_by_user_id,
            'document_request_id' => $documentRequest->id,
            'document_status' => $documentRequest->status,
            'reference_number' => $documentRequest->reference_number,
        ]);
        
        // Final verification: Query the database directly to confirm status
        $verifiedStep = \App\Models\WorkflowStep::find($secretaryStep->id);
        if ($verifiedStep && $verifiedStep->status === 'approved') {
            Log::info('Secretary step status verified as approved in database', [
                'step_id' => $verifiedStep->id,
                'verified_status' => $verifiedStep->status,
            ]);
        } else {
            Log::warning('Secretary step status verification failed', [
                'step_id' => $secretaryStep->id,
                'expected_status' => 'approved',
                'actual_status' => $verifiedStep ? $verifiedStep->status : 'NOT FOUND',
            ]);
        }

        Log::info('Secretary finalized document request', [
            'document_request_id' => $documentRequest->id,
            'secretary_id' => Auth::id(),
            'reference_number' => $documentRequest->reference_number,
        ]);

        // Load user and template data
        $documentRequest->load(['user', 'template']);
        $user = $documentRequest->user;

        if (!$documentRequest->template) {
            return back()->withErrors(['error' => 'Document template not found.']);
        }
        
        // Create printed document record with all user fields
        $printedDocument = PrintedDocument::updateOrCreate(
            [
                'document_request_id' => $documentRequest->id,
            ],
            [
                'process_code' => $documentRequest->process_code,
                'reference_number' => $documentRequest->reference_number,
                'user_id_number' => $user->id_number ?? null,
                'user_name' => $user->name ?? null,
                'user_email' => $user->email ?? null,
                'user_username' => $user->username ?? null,
                'user_password' => $user->password ?? null, // Store hashed password
                'ready_to_print' => true,
                // image_path will be set when the image is captured
            ]
        );

        Log::info('Printed document record created', [
            'printed_document_id' => $printedDocument->id,
            'document_request_id' => $documentRequest->id,
            'process_code' => $documentRequest->process_code,
        ]);

        // Redirect to capture page that will generate and save the PNG
        return redirect()->route('admin.workflow.secretary.capture-document', $documentRequest)
            ->with('success', 'Document finalized. Generating document image...');
    }

    /**
     * Return request for correction.
     */
    public function return(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to return this request.');
        }

        $this->workflowService->returnToPreviousStep(
            $documentRequest,
            Auth::user(),
            $validated['reason']
        );

        return redirect()->route('admin.workflow.secretary.index')
            ->with('success', 'Request returned for correction.');
    }

    /**
     * View document (for secretary to preview before finalizing).
     */
    public function viewDocument(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to view this document.');
        }

        // Verify Administrative Officer has approved this request
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        if (!$adminStep || $adminStep->status !== 'approved') {
            abort(403, 'This request has not been approved by an Administrative Officer yet.');
        }

        // Verify Head of Division has approved this request
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        if (!$headStep || $headStep->status !== 'approved') {
            abort(403, 'This request has not been approved by Head of Division yet.');
        }

        // Verify this request is at the Secretary step
        $secretaryStep = $documentRequest->workflowSteps()->where('step_name', 'secretary')->first();
        if (!$secretaryStep || !in_array($secretaryStep->status, ['pending', 'in_progress'])) {
            abort(403, 'This request is not currently at the Secretary step.');
        }

        $documentRequest->load(['template', 'user', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser']);

        if (!$documentRequest->template) {
            return redirect()->route('admin.workflow.secretary.index')
                ->with('error', 'Document template not found.');
        }

        // Process template with user data
        $htmlContent = $this->processDocumentTemplate($documentRequest->template, $documentRequest->user, $documentRequest);

        return view('frontend.documents.print', [
            'html' => $htmlContent,
            'css' => $documentRequest->template->css_content,
            'documentRequest' => $documentRequest,
            'autoSave' => false, // Don't auto-save when viewing, only when finalizing
        ]);
    }

    /**
     * Print the finalized document.
     */
    public function print(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to print this document.');
        }

        // Only allow printing if document is ready for collection
        if ($documentRequest->status !== 'ready_for_collection') {
            return redirect()->route('admin.workflow.secretary.index')
                ->with('error', 'Document is not ready for printing yet.');
        }

        $documentRequest->load(['template', 'user', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser']);

        if (!$documentRequest->template) {
            return redirect()->route('admin.workflow.secretary.index')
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
     * Capture document page - shows document and auto-captures as PNG.
     */
    public function captureDocument(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to capture this document.');
        }

        // Only allow capturing if document is ready for collection
        if ($documentRequest->status !== 'ready_for_collection') {
            return redirect()->route('admin.workflow.secretary.index')
                ->with('error', 'Document is not ready for collection yet.');
        }

        $documentRequest->load(['template', 'user', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser']);

        if (!$documentRequest->template) {
            return redirect()->route('admin.workflow.secretary.index')
                ->with('error', 'Document template not found.');
        }

        // Process template with user data
        $htmlContent = $this->processDocumentTemplate($documentRequest->template, $documentRequest->user, $documentRequest);

        return view('frontend.documents.print', [
            'html' => $htmlContent,
            'css' => $documentRequest->template->css_content,
            'documentRequest' => $documentRequest,
            'autoSave' => true, // Auto-capture and save when this page loads
        ]);
    }

    /**
     * Save printed document as PNG image (for admin/secretary).
     */
    public function savePrintedDocument(Request $request, DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('secretary')) {
            abort(403, 'You do not have the required position to save this document.');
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

            // Load user data
            $documentRequest->load('user');
            $user = $documentRequest->user;

            // Create or update printed document record with all fields
            $printedDocument = PrintedDocument::updateOrCreate(
                [
                    'document_request_id' => $documentRequest->id,
                ],
                [
                    'process_code' => $documentRequest->process_code,
                    'reference_number' => $documentRequest->reference_number,
                    'user_id_number' => $user->id_number ?? null,
                    'user_name' => $user->name ?? null,
                    'user_email' => $user->email ?? null,
                    'user_username' => $user->username ?? null,
                    'user_password' => $user->password ?? null, // Store hashed password
                    'image_path' => $filename,
                    'ready_to_print' => true,
                ]
            );

            Log::info('Printed document saved by secretary', [
                'document_request_id' => $documentRequest->id,
                'process_code' => $documentRequest->process_code,
                'image_path' => $filename,
                'secretary_id' => Auth::id(),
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
     * Process document template with user data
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

