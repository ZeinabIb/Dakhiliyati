<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DocumentTemplate;
use App\Models\DocumentRequest;
use App\Models\User;
use App\Models\CriminalRecord;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DocumentTemplateController extends AdminController
{
    /**
     * Display a listing of the templates.
     */
    public function index()
    {
        $templates = DocumentTemplate::latest()->paginate(15);
        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        return view('admin.templates.create');
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'template_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB max
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240', // 10MB max
            'logo_width' => 'nullable|integer|min:50|max:1000',
            'logo_max_height' => 'nullable|integer|min:50|max:1000',
            'html_content' => 'required|string',
            'css_content' => 'nullable|string',
            'fields' => 'nullable|string', // JSON string
        ]);

        // Handle template image upload
        $imagePath = null;
        if ($request->hasFile('template_image')) {
            $imagePath = $request->file('template_image')->store('templates', 'public');
        }

        // Handle logo image upload
        $logoPath = null;
        $htmlContent = $validated['html_content'];
        if ($request->hasFile('logo_image')) {
            $logoPath = $request->file('logo_image')->store('templates/logos', 'public');
            $logoUrl = asset('storage/' . $logoPath);
            $logoImg = '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES) . '" alt="وزارة الداخلية والبلديات" class="logo-image">';
            
            // Find the position of header-logo opening tag
            $startPos = strpos($htmlContent, '<div class="header-logo">');
            
            if ($startPos !== false) {
                // Find the closing </div> tag for header-logo by counting divs
                $pos = $startPos + strlen('<div class="header-logo">');
                $depth = 1;
                $closeTagPos = false;
                
                while ($pos < strlen($htmlContent) && $depth > 0) {
                    $nextOpen = strpos($htmlContent, '<div', $pos);
                    $nextClose = strpos($htmlContent, '</div>', $pos);
                    
                    if ($nextClose === false) break;
                    
                    if ($nextOpen !== false && $nextOpen < $nextClose) {
                        $depth++;
                        $pos = $nextOpen + 4;
                    } else {
                        $depth--;
                        if ($depth == 0) {
                            $closeTagPos = $nextClose;
                            break;
                        }
                        $pos = $nextClose + 6;
                    }
                }
                
                if ($closeTagPos !== false) {
                    // Check if logo-sub-text exists in the original content
                    $logoSubTextExists = strpos(substr($htmlContent, $startPos, $closeTagPos - $startPos), 'logo-sub-text') !== false;
                    $logoSubText = $logoSubTextExists ? '<div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>' : '';
                    
                    $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                    $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                    $htmlContent = $before . $logoImg . $logoSubText . '</div>' . $after;
                } else {
                    // Fallback: find document-title or header-text as reference
                    $docTitlePos = strpos($htmlContent, '<div class="document-title">', $startPos);
                    $headerTextPos = strpos($htmlContent, '<div class="header-text">', $startPos);
                    $refPos = $docTitlePos !== false ? $docTitlePos : ($headerTextPos !== false ? $headerTextPos : false);
                    
                    if ($refPos !== false) {
                        $closeTagPos = strrpos(substr($htmlContent, $startPos, $refPos - $startPos), '</div>');
                        if ($closeTagPos !== false) {
                            $closeTagPos += $startPos;
                            $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                            $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                            $htmlContent = $before . $logoImg . '</div>' . $after;
                        }
                    }
                }
            }
        } else {
            // If no logo, remove the {{#if}} block and show placeholder (keep the {{else}} content)
            $htmlContent = preg_replace('/\{\{#if logo_image\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
            $htmlContent = str_replace('{{/if}}', '', $htmlContent);
            $htmlContent = str_replace('{{logo_image}}', '', $htmlContent);
        }

        // Parse fields JSON
        $fields = null;
        if (!empty($validated['fields'])) {
            $fields = json_decode($validated['fields'], true);
        }

        // Process CSS to inject logo size
        $logoWidth = $validated['logo_width'] ?? 200;
        $logoMaxHeight = $validated['logo_max_height'] ?? 250;
        $cssContent = $this->processLogoSizeInCSS($validated['css_content'] ?? '', $logoWidth, $logoMaxHeight);

        $template = DocumentTemplate::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'logo_path' => $logoPath,
            'logo_width' => $logoWidth,
            'logo_max_height' => $logoMaxHeight,
            'html_content' => $htmlContent,
            'css_content' => $cssContent,
            'fields' => $fields,
            'is_active' => true,
        ]);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template created successfully.');
    }

    /**
     * Display the specified template.
     */
    public function show(DocumentTemplate $template)
    {
        // Process the HTML content to replace logo placeholders (no user data for preview)
        $htmlContent = $this->processTemplateHtml($template);
        
        // For preview, clean up conditional syntax but keep template structure
        $htmlContent = $this->cleanTemplateForPreview($htmlContent);
        
        // Ensure we have valid HTML
        if (empty($htmlContent) || strlen($htmlContent) < 100) {
            // Fallback to original if processing failed
            $htmlContent = $template->html_content;
            // Just remove conditional syntax, keep placeholders visible
            $htmlContent = preg_replace('/\{\{#if[^}]+\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{else\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/if\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{#each[^}]+\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/each\}\}/', '', $htmlContent);
        }
        
        $template->processed_html = $htmlContent;
        
        return view('admin.templates.show', compact('template'));
    }
    
    /**
     * Clean template HTML for preview (when no user/document request)
     */
    private function cleanTemplateForPreview($htmlContent)
    {
        // Only process criminal records section if it exists (for criminal record template)
        $tbodyStart = strpos($htmlContent, '<tbody>');
        $tbodyEnd = strpos($htmlContent, '</tbody>', $tbodyStart);
        
        if ($tbodyStart !== false && $tbodyEnd !== false && strpos($htmlContent, 'criminal-records-section') !== false) {
            $beforeTbody = substr($htmlContent, 0, $tbodyStart + strlen('<tbody>'));
            $afterTbody = substr($htmlContent, $tbodyEnd);
            
            // Show default "لا حكم عليه" for preview
            $noRecordHtml = '<tr><td colspan="3" class="no-record"><div class="no-record-text">لا حكم عليه</div></td></tr>';
            $htmlContent = $beforeTbody . $noRecordHtml . $afterTbody;
        }
        
        // Remove all conditional syntax
        $htmlContent = preg_replace('/\{\{#if has_criminal_records\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{\/if\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{#each criminal_records\}\}[\s\S]*?\{\{\/each\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{judgment_date\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{court_name\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{crime_type_and_sentence\}\}/', '', $htmlContent);
        
        // Remove gender conditional syntax
        $htmlContent = preg_replace('/\{\{#if is_male\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{#if is_female\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{#if logo_image\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{else\}\}/', '', $htmlContent);
        $htmlContent = preg_replace('/\{\{\/if\}\}/', '', $htmlContent);
        
        // For preview, keep placeholders visible (don't remove them)
        // This allows the template structure to be visible in preview
        // Placeholders will be replaced when generating actual documents
        
        return $htmlContent;
    }
    
    /**
     * Process template HTML to replace placeholders with actual values
     */
    private function processTemplateHtml(DocumentTemplate $template, User $user = null, DocumentRequest $documentRequest = null)
    {
        $htmlContent = $template->html_content;
        
        // Process logo - find the header-logo div and replace its content
        if ($template->logo_path) {
            $logoUrl = asset('storage/' . $template->logo_path);
            $logoImg = '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES) . '" alt="قوى الأمن الداخلي" class="logo-image">';
            
            // Find the position of header-logo opening tag
            $startPos = strpos($htmlContent, '<div class="header-logo">');
            
            if ($startPos !== false) {
                // Find the closing </div> tag for header-logo by finding the next </div> after header-text starts
                // First, find where header-text starts
                $headerTextPos = strpos($htmlContent, '<div class="header-text">', $startPos);
                
                if ($headerTextPos !== false) {
                    // Find the </div> that closes header-logo (should be right before header-text)
                    $closeTagPos = strrpos(substr($htmlContent, $startPos, $headerTextPos - $startPos), '</div>');
                    
                    if ($closeTagPos !== false) {
                        $closeTagPos += $startPos; // Adjust to absolute position
                        // Get everything before header-logo opening tag + the tag itself
                        $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                        // Get everything after the closing </div> of header-logo
                        $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                        // Combine: before + logo image + closing tag + after
                        $htmlContent = $before . $logoImg . '</div>' . $after;
                    } else {
                        // Fallback: if we can't find the closing tag, use regex
                        $pattern = '/(<div class="header-logo">)([\s\S]*?)(<\/div>\s*<div class="header-text">)/';
                        $replacement = '$1' . $logoImg . '$3';
                        $htmlContent = preg_replace($pattern, $replacement, 1);
                    }
                } else {
                    // Fallback: if header-text not found, use regex
                    $pattern = '/(<div class="header-logo">)([\s\S]*?)(<\/div>)/';
                    $replacement = '$1' . $logoImg . '$3';
                    $htmlContent = preg_replace($pattern, $replacement, 1);
                }
            }
        } else {
            // No logo - remove conditional but keep placeholder
            $htmlContent = preg_replace('/\{\{#if logo_image\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
            $htmlContent = str_replace('{{/if}}', '', $htmlContent);
        }
        
        // Process dynamic placeholders if user and document request are provided
        if ($user && $documentRequest) {
            $htmlContent = $this->replaceDynamicPlaceholders($htmlContent, $user, $documentRequest);
        }
        
        return $htmlContent;
    }

    /**
     * Replace dynamic placeholders in template HTML
     */
    private function replaceDynamicPlaceholders($htmlContent, User $user, DocumentRequest $documentRequest)
    {
        $requestNumber = $documentRequest->request_number;
        
        // Convert number to Arabic numerals and text
        $arabicNumber = $this->numberToArabic($requestNumber);
        $numberText = $this->numberToArabicText($requestNumber);
        
        // Replace document number placeholders
        $htmlContent = str_replace('{{document_number_arabic}}', $arabicNumber, $htmlContent);
        $htmlContent = str_replace('{{document_number_text}}', $numberText, $htmlContent);
        
        // Replace location placeholder
        $location = $documentRequest->location ?? 'جونية'; // Default location
        $htmlContent = str_replace('{{issue_location}}', $location, $htmlContent);
        
        // Get criminal records for this user
        $criminalRecords = $user->criminalRecords()->orderBy('judgment_date', 'desc')->get();
        $hasCriminalRecords = $criminalRecords->isNotEmpty();
        
        // Replace criminal records section
        // Find the tbody section and replace its content
        $tbodyStart = strpos($htmlContent, '<tbody>');
        $tbodyEnd = strpos($htmlContent, '</tbody>', $tbodyStart);
        
        if ($tbodyStart !== false && $tbodyEnd !== false) {
            $beforeTbody = substr($htmlContent, 0, $tbodyStart + strlen('<tbody>'));
            $afterTbody = substr($htmlContent, $tbodyEnd);
            
            if ($hasCriminalRecords) {
                // Generate table rows for each criminal record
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
                // No records - show "لا حكم عليه"
                $noRecordHtml = '<tr><td colspan="3" class="no-record"><div class="no-record-text">لا حكم عليه</div></td></tr>';
                $htmlContent = $beforeTbody . $noRecordHtml . $afterTbody;
            }
            
            // Clean up any remaining conditional syntax (remove all handlebars-like syntax)
            $htmlContent = preg_replace('/\{\{#if has_criminal_records\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/if\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{#each criminal_records\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{\/each\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{judgment_date\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{court_name\}\}/', '', $htmlContent);
            $htmlContent = preg_replace('/\{\{crime_type_and_sentence\}\}/', '', $htmlContent);
        }
        
        // Replace other user data placeholders
        $replacements = [
            '{{name}}' => $user->name ?? '',
            '{{father_name}}' => $user->father_name ?? '',
            '{{mother_name}}' => $user->mother_name ?? '',
            '{{date_of_birth}}' => $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '',
            '{{place_of_birth}}' => $user->place_of_birth ?? '',
            '{{registration_number}}' => $user->registration_number ?? '',
            '{{registration_place}}' => $user->neighborhood ?? '',
            '{{gender}}' => $user->gender ?? '',
            '{{nationality}}' => 'لبناني', // Default or from user data
            '{{issue_date}}' => $documentRequest->created_at->format('Y-m-d'),
            '{{request_date}}' => $documentRequest->created_at->format('Y-m-d'),
            '{{request_location}}' => $location,
            '{{reference_number}}' => $documentRequest->id ?? '',
            '{{document_number}}' => $documentRequest->id ?? '',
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
     * Process CSS to inject logo size dynamically
     */
    private function processLogoSizeInCSS($cssContent, $logoWidth, $logoMaxHeight)
    {
        // Replace or add logo-image CSS rules
        $logoImageRule = ".logo-image {\n    width: {$logoWidth}px;\n    height: auto;\n    max-height: {$logoMaxHeight}px;\n    object-fit: contain;\n    display: block;\n}";
        
        // Check if .logo-image rule exists
        if (preg_match('/\.logo-image\s*\{[^}]*\}/', $cssContent)) {
            // Replace existing rule
            $cssContent = preg_replace(
                '/\.logo-image\s*\{[^}]*\}/',
                $logoImageRule,
                $cssContent
            );
        } else {
            // Add new rule if it doesn't exist
            $cssContent .= "\n\n" . $logoImageRule;
        }
        
        return $cssContent;
    }

    /**
     * Convert number to Arabic text
     */
    private function numberToArabicText($number)
    {
        $arabicText = [
            1 => 'واحد',
            2 => 'اثنين',
            3 => 'ثلاثة',
            4 => 'أربعة',
            5 => 'خمسة',
            6 => 'ستة',
            7 => 'سبعة',
            8 => 'ثمانية',
            9 => 'تسعة',
            10 => 'عشرة',
        ];
        
        return $arabicText[$number] ?? (string)$number;
    }

    /**
     * Generate a document for a user
     */
    public function generate(Request $request, DocumentTemplate $template, User $user)
    {
        $validated = $request->validate([
            'location' => 'nullable|string|max:255',
        ]);
        
        // Get next request number for this user and template
        $requestNumber = $user->getNextRequestNumber($template->id);
        
        // Create document request
        $documentRequest = DocumentRequest::create([
            'user_id' => $user->id,
            'document_template_id' => $template->id,
            'location' => $validated['location'] ?? 'جونية',
            'request_number' => $requestNumber,
            'data' => $request->except(['location', '_token']), // Store any additional data
        ]);
        
        // Process template HTML with dynamic values
        $htmlContent = $this->processTemplateHtml($template, $user, $documentRequest);
        
        return view('admin.templates.generated', [
            'html' => $htmlContent,
            'css' => $template->css_content,
            'document_request' => $documentRequest,
            'template' => $template,
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(DocumentTemplate $template)
    {
        return view('admin.templates.edit', compact('template'));
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, DocumentTemplate $template)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'template_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'logo_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'logo_width' => 'nullable|integer|min:50|max:1000',
            'logo_max_height' => 'nullable|integer|min:50|max:1000',
            'html_content' => 'required|string',
            'css_content' => 'nullable|string',
            'fields' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Handle template image upload
        if ($request->hasFile('template_image')) {
            // Delete old image
            if ($template->image_path) {
                Storage::disk('public')->delete($template->image_path);
            }
            $imagePath = $request->file('template_image')->store('templates', 'public');
            $validated['image_path'] = $imagePath;
        }

        // Handle logo image upload
        $htmlContent = $validated['html_content'];
        if ($request->hasFile('logo_image')) {
            // Delete old logo if exists
            if ($template->logo_path) {
                Storage::disk('public')->delete($template->logo_path);
            }
            $logoPath = $request->file('logo_image')->store('templates/logos', 'public');
            $logoUrl = asset('storage/' . $logoPath);
            $logoImg = '<img src="' . htmlspecialchars($logoUrl, ENT_QUOTES) . '" alt="وزارة الداخلية والبلديات" class="logo-image">';
            
            // Find the position of header-logo opening tag
            $startPos = strpos($htmlContent, '<div class="header-logo">');
            
            if ($startPos !== false) {
                // Find the closing </div> tag for header-logo by counting divs
                // Look for the closing tag that matches the opening header-logo div
                $pos = $startPos + strlen('<div class="header-logo">');
                $depth = 1;
                $closeTagPos = false;
                
                while ($pos < strlen($htmlContent) && $depth > 0) {
                    $nextOpen = strpos($htmlContent, '<div', $pos);
                    $nextClose = strpos($htmlContent, '</div>', $pos);
                    
                    if ($nextClose === false) break;
                    
                    if ($nextOpen !== false && $nextOpen < $nextClose) {
                        $depth++;
                        $pos = $nextOpen + 4;
                    } else {
                        $depth--;
                        if ($depth == 0) {
                            $closeTagPos = $nextClose;
                            break;
                        }
                        $pos = $nextClose + 6;
                    }
                }
                
                if ($closeTagPos !== false) {
                    // Get everything before header-logo opening tag + the tag itself
                    $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                    // Get everything after the closing </div> of header-logo
                    $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                    // Combine: before + logo image + logo-sub-text + closing tag + after
                    $logoSubText = '<div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>';
                    $htmlContent = $before . $logoImg . $logoSubText . '</div>' . $after;
                } else {
                    // Fallback: find next </div> after logo-sub-text or before document-title
                    $docTitlePos = strpos($htmlContent, '<div class="document-title">', $startPos);
                    if ($docTitlePos !== false) {
                        $closeTagPos = strrpos(substr($htmlContent, $startPos, $docTitlePos - $startPos), '</div>');
                        if ($closeTagPos !== false) {
                            $closeTagPos += $startPos;
                            $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                            $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                            $logoSubText = '<div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>';
                            $htmlContent = $before . $logoImg . $logoSubText . '</div>' . $after;
                        }
                    }
                }
            }
            
            $validated['logo_path'] = $logoPath;
        } else {
            // Keep existing logo if not updating - preserve the logo_path
            if ($template->logo_path) {
                $validated['logo_path'] = $template->logo_path; // Preserve existing logo path
                $existingLogoUrl = asset('storage/' . $template->logo_path);
                $logoImg = '<img src="' . htmlspecialchars($existingLogoUrl, ENT_QUOTES) . '" alt="وزارة الداخلية والبلديات" class="logo-image">';
                
                // Find the position of header-logo opening tag
                $startPos = strpos($htmlContent, '<div class="header-logo">');
                
                if ($startPos !== false) {
                    // Find the closing </div> tag for header-logo by counting divs
                    $pos = $startPos + strlen('<div class="header-logo">');
                    $depth = 1;
                    $closeTagPos = false;
                    
                    while ($pos < strlen($htmlContent) && $depth > 0) {
                        $nextOpen = strpos($htmlContent, '<div', $pos);
                        $nextClose = strpos($htmlContent, '</div>', $pos);
                        
                        if ($nextClose === false) break;
                        
                        if ($nextOpen !== false && $nextOpen < $nextClose) {
                            $depth++;
                            $pos = $nextOpen + 4;
                        } else {
                            $depth--;
                            if ($depth == 0) {
                                $closeTagPos = $nextClose;
                                break;
                            }
                            $pos = $nextClose + 6;
                        }
                    }
                    
                    if ($closeTagPos !== false) {
                        $before = substr($htmlContent, 0, $startPos + strlen('<div class="header-logo">'));
                        $after = substr($htmlContent, $closeTagPos + strlen('</div>'));
                        $logoSubText = '<div class="logo-sub-text">المديرية العامة للأحوال الشخصية</div>';
                        $htmlContent = $before . $logoImg . $logoSubText . '</div>' . $after;
                    }
                }
            } else {
                // No logo, remove the {{#if}} block and show placeholder (keep the {{else}} content)
                $validated['logo_path'] = null; // Explicitly set to null if no logo exists
                $htmlContent = preg_replace('/\{\{#if logo_image\}\}[\s\S]*?\{\{else\}\}/', '', $htmlContent);
                $htmlContent = str_replace('{{/if}}', '', $htmlContent);
                $htmlContent = str_replace('{{logo_image}}', '', $htmlContent);
            }
        }
        $validated['html_content'] = $htmlContent;

        // Parse fields JSON
        if (!empty($validated['fields'])) {
            $validated['fields'] = json_decode($validated['fields'], true);
        } else {
            $validated['fields'] = null;
        }

        // Process CSS to inject logo size
        $logoWidth = $validated['logo_width'] ?? $template->logo_width ?? 200;
        $logoMaxHeight = $validated['logo_max_height'] ?? $template->logo_max_height ?? 250;
        $validated['css_content'] = $this->processLogoSizeInCSS($validated['css_content'] ?? $template->css_content ?? '', $logoWidth, $logoMaxHeight);
        
        // Set default logo sizes if not provided
        $validated['logo_width'] = $logoWidth;
        $validated['logo_max_height'] = $logoMaxHeight;

        $validated['slug'] = Str::slug($validated['name']);

        $template->update($validated);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template updated successfully.');
    }

    /**
     * Remove the specified template from storage.
     */
    public function destroy(DocumentTemplate $template)
    {
        // Delete images if exist
        if ($template->image_path) {
            Storage::disk('public')->delete($template->image_path);
        }
        if ($template->logo_path) {
            Storage::disk('public')->delete($template->logo_path);
        }

        $template->delete();

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template deleted successfully.');
    }
}
