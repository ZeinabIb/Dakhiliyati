// ID Reader - Google Cloud Vision API OCR

// Check configuration status on page load
async function checkConfigStatus() {
    try {
        const response = await fetch('/admin/id-reader/check-config');
        const status = await response.json();
        
        const configStatusDiv = document.getElementById('config-status');
        if (!configStatusDiv) return;
        
        const isConfigured = (status.config_credentials_path && status.config_credentials_path !== 'NOT SET' && status.file_exists === 'YES') ||
                            (status.config_credentials_json && status.config_credentials_json !== 'NOT SET');
        
        if (isConfigured) {
            configStatusDiv.className = 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4 mt-6';
            configStatusDiv.innerHTML = `
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-green-600 dark:text-green-400 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-sm font-semibold text-green-800 dark:text-green-200">Google Cloud Vision API is configured!</p>
                        <p class="text-sm text-green-700 dark:text-green-300 mt-1">You can now upload ID images to extract information.</p>
                    </div>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error checking config:', error);
    }
}

// Function to initialize when DOM is ready
function initializeIdReader() {
    console.log('Initializing ID Reader...');
    // Check configuration status
    checkConfigStatus();
    // Setup drag and drop for front ID
    const frontDropzone = document.getElementById('front-dropzone');
    console.log('Front dropzone found:', !!frontDropzone);
    const frontInput = document.getElementById('front-input');
    const frontPreview = document.getElementById('front-preview');
    const frontImage = document.getElementById('front-image');
    const frontPlaceholder = document.getElementById('front-placeholder');
    const frontLoading = document.getElementById('front-loading');

    // Setup drag and drop for back ID
    const backDropzone = document.getElementById('back-dropzone');
    const backInput = document.getElementById('back-input');
    const backPreview = document.getElementById('back-preview');
    const backImage = document.getElementById('back-image');
    const backPlaceholder = document.getElementById('back-placeholder');
    const backLoading = document.getElementById('back-loading');
    console.log('Back dropzone found:', !!backDropzone);

    // Check if all required elements exist
    if (!frontDropzone || !frontInput || !frontPreview || !frontImage || !frontPlaceholder || !frontLoading) {
        console.error('Front dropzone elements not found:', {
            frontDropzone: !!frontDropzone,
            frontInput: !!frontInput,
            frontPreview: !!frontPreview,
            frontImage: !!frontImage,
            frontPlaceholder: !!frontPlaceholder,
            frontLoading: !!frontLoading
        });
        return;
    }

    if (!backDropzone || !backInput || !backPreview || !backImage || !backPlaceholder || !backLoading) {
        console.error('Back dropzone elements not found:', {
            backDropzone: !!backDropzone,
            backInput: !!backInput,
            backPreview: !!backPreview,
            backImage: !!backImage,
            backPlaceholder: !!backPlaceholder,
            backLoading: !!backLoading
        });
        return;
    }
    
    console.log('All elements found, setting up drag and drop...');

    // Prevent default drag behavior on document to allow drops (only add once)
    if (!window.idReaderDragHandlersAdded) {
        document.addEventListener('dragover', (e) => {
            e.preventDefault();
        });
        
        document.addEventListener('drop', (e) => {
            // Only prevent default if not dropping on a dropzone
            if (!e.target.closest('.upload-zone')) {
                e.preventDefault();
            }
        });
        window.idReaderDragHandlersAdded = true;
    }

    // Common drag and drop handlers
    function setupDropzone(dropzone, input, preview, image, placeholder, loading, side) {
        console.log(`Setting up dropzone for ${side}...`);
        
        // Click to upload
        dropzone.addEventListener('click', () => {
            console.log(`${side} dropzone clicked`);
            input.click();
        });
        
        // Track drag state to prevent flickering
        let dragCounter = 0;
        
        // Drag and drop
        dropzone.addEventListener('dragenter', (e) => {
            console.log(`${side} dragenter`);
            e.preventDefault();
            e.stopPropagation();
            dragCounter++;
            dropzone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
        });
        
        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            e.stopPropagation();
            e.dataTransfer.dropEffect = 'copy';
            dropzone.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
        });
        
        dropzone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            e.stopPropagation();
            dragCounter--;
            if (dragCounter === 0) {
                console.log(`${side} dragleave - removing highlight`);
                dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
            }
        });
        
        dropzone.addEventListener('drop', (e) => {
            console.log(`${side} drop event fired`);
            e.preventDefault();
            e.stopPropagation();
            dragCounter = 0;
            dropzone.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900');
            
            const files = e.dataTransfer.files;
            console.log(`${side} dropped ${files.length} file(s)`);
            if (files.length > 0) {
                handleFile(files[0], input, preview, image, placeholder, loading, side);
            }
        });
        
        console.log(`${side} dropzone setup complete`);
        
        input.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0], input, preview, image, placeholder, loading, side);
            }
        });
    }

    async function handleFile(file, input, preview, image, placeholder, loading, side) {
        if (!file.type.startsWith('image/')) {
            alert('Please upload an image file');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = async (e) => {
            const imageUrl = e.target.result;
            if (image) image.src = imageUrl;
            
            // Show preview and hide placeholder (using style.display since it's inline style)
            if (preview && preview.style) preview.style.display = 'block';
            if (placeholder && placeholder.style) placeholder.style.display = 'none';
            if (loading && loading.style) loading.style.display = 'block';
            
            console.log(`Image loaded for ${side}, showing preview...`);
            
            try {
                // Send image to backend for Google Cloud Vision OCR
                console.log(`Processing ${side} image...`);
                await processImageWithGoogleOCR(file, side);
                console.log(`✅ Successfully processed ${side} image`);
            } catch (error) {
                console.error(`❌ Error processing ${side} image:`, error);
                
                // Show error message to user
                let errorMessage = error.message || 'Unknown error occurred';
                
                // If it's a detailed error from the server, show it
                if (error.message && error.message.length > 100) {
                    // For long error messages, show a modal instead of alert
                    showErrorModal(`OCR Processing Error (${side})`, errorMessage);
                } else {
                    alert(`Error processing ${side} image: ${errorMessage}`);
                }
            } finally {
                // Hide loading indicator after processing is complete
                if (loading && loading.style) {
                    loading.style.display = 'none';
                }
                console.log(`Loading indicator hidden for ${side}`);
            }
        };
        reader.readAsDataURL(file);
    }

    // Process image using Google Cloud Vision API via backend
    async function processImageWithGoogleOCR(file, side) {
        console.log(`Starting OCR processing for ${side}...`, {
            fileName: file.name,
            fileSize: file.size,
            fileType: file.type
        });
        
        const formData = new FormData();
        formData.append('image', file);
        formData.append('side', side);

        // Update loading text
        const loadingElements = document.querySelectorAll(`[id$="-loading"] p`);
        loadingElements.forEach(el => {
            if (el.textContent.includes('Processing')) {
                el.textContent = 'Processing with Google Cloud Vision...';
            }
        });

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            
            if (!csrfToken) {
                console.error('CSRF token not found');
                throw new Error('CSRF token not found. Please refresh the page.');
            }

            console.log('Sending OCR request to /admin/id-reader/ocr...');
            const response = await fetch('/admin/id-reader/ocr', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            });

            console.log('OCR Response received:', {
                status: response.status,
                statusText: response.statusText,
                contentType: response.headers.get('content-type')
            });

            // Check if response is actually JSON
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Non-JSON response received:', text.substring(0, 500));
                throw new Error('Server returned an error page. Check console for details. Status: ' + response.status);
            }

            const data = await response.json();

            if (!response.ok || !data.success) {
                // Show detailed error message
                let errorMessage = data.error || 'OCR processing failed';
                
                // Show original error in console for debugging
                if (data.original_error) {
                    console.error('Original error:', data.original_error);
                }
                if (data.error_type) {
                    console.error('Error type:', data.error_type);
                }
                
                // Check if this is a billing error
                if (data.details && data.details.billing_required) {
                    // Show billing error modal
                    showBillingErrorModal(errorMessage, data.details);
                    return;
                }
                
                // Check if this is a network error
                if (data.is_network_error || errorMessage.includes('Network Connection Error') || errorMessage.includes('Could not resolve host')) {
                    // Show network error modal
                    showNetworkErrorModal(errorMessage);
                    return;
                }
                
                // If there are details, format them nicely
                if (data.details) {
                    console.error('Configuration Details:', data.details);
                    
                    // Create a detailed error display
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
                    errorDiv.innerHTML = `
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-xl font-bold text-red-600 dark:text-red-400">Configuration Error</h3>
                                    <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="space-y-4">
                                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded p-4">
                                        <pre class="text-sm text-red-800 dark:text-red-200 whitespace-pre-wrap font-mono">${errorMessage}</pre>
                                    </div>
                                    ${data.details ? `
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded p-4">
                                        <h4 class="font-semibold mb-2 text-gray-900 dark:text-white">Configuration Details:</h4>
                                        <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-300">
                                            <li>• .env file: ${data.details.env_file_exists ? '✅ Found' : '❌ Not found'}</li>
                                            <li>• GOOGLE_APPLICATION_CREDENTIALS: ${data.details.env_credentials_path}</li>
                                            <li>• GOOGLE_CREDENTIALS_JSON: ${data.details.env_credentials_json}</li>
                                            <li>• Config loaded: ${data.details.config_credentials_path !== 'NOT SET' || data.details.config_credentials_json !== 'NOT SET' ? '✅ Yes' : '❌ No'}</li>
                                            ${data.details.credentials_file_exists !== undefined ? `<li>• Credentials file: ${data.details.credentials_file_exists ? '✅ Exists' : '❌ Not found'}</li>` : ''}
                                        </ul>
                                    </div>
                                    ` : ''}
                                    <div class="flex space-x-2">
                                        <a href="/admin/id-reader/setup" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">
                                            📋 Setup Instructions
                                        </a>
                                        <a href="/admin/id-reader/check-config" target="_blank" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 text-sm">
                                            🔍 Check Config
                                        </a>
                                        <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 text-sm">
                                            Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    document.body.appendChild(errorDiv);
                }
                
                throw new Error(errorMessage);
            }

            const text = data.text || '';
            console.log(`✅ OCR Success! Extracted text from ${side}:`, text.substring(0, 200) + (text.length > 200 ? '...' : ''));

            // Handle face image extraction if present (only for front side)
            if (side === 'front' && data.face_image) {
                console.log('✅ Face image extracted!');
                displayExtractedFace(data.face_image);
                // Store face image for form submission
                window.extractedFaceImage = data.face_image;
            }

            // Show extracted text in debug panel
            showExtractedText(side, text);

            // Clean the text first
            const cleanedText = cleanText(text);
            console.log(`Cleaned text from ${side}:`, cleanedText.substring(0, 200) + (cleanedText.length > 200 ? '...' : ''));

            if (side === 'front') {
                extractFrontData(cleanedText, text);
            } else {
                extractBackData(cleanedText, text);
            }
            
            console.log(`✅ OCR processing complete for ${side}`);
        } catch (error) {
            console.error(`❌ OCR Error for ${side}:`, error);
            console.error('Error details:', {
                message: error.message,
                stack: error.stack
            });
            
            // Show error to user
            let errorMessage = error.message || 'OCR processing failed';
            if (error.message && error.message.includes('Server returned an error page')) {
                errorMessage = 'Server error occurred. Please check the browser console for details.';
            }
            
            alert(`OCR Error: ${errorMessage}`);
            throw error;
        }
    }

    // Display extracted face image
    function displayExtractedFace(faceImageBase64) {
        // Check if face preview container exists, if not create it
        let faceContainer = document.getElementById('extracted-face-container');
        if (!faceContainer) {
            // Find the grid container that holds the front and back ID cards
            const gridContainer = document.querySelector('.grid.grid-2');
            if (!gridContainer || !gridContainer.parentNode) {
                console.error('Grid container not found, cannot display face image');
                return;
            }
            
            // Create a new row below the grid for the face image
            const faceRow = document.createElement('div');
            faceRow.id = 'extracted-face-container';
            faceRow.style.marginTop = '1.5rem';
            faceRow.style.width = '100%';
            
            faceRow.innerHTML = `
                <div class="card" style="width: 100%;">
                    <div class="card-title" style="display: flex; align-items: center; gap: 0.5rem;">
                        <svg style="width: 20px; height: 20px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Extracted Face Image
                    </div>
                    <div style="text-align: center; padding: 2rem; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; margin: 1rem;">
                        <div style="display: inline-block; padding: 1rem; background: white; border-radius: 16px; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); max-width: 100%;">
                            <img id="extracted-face-image" src="" alt="Extracted Face" style="width: auto; max-width: 300px; height: auto; max-height: 400px; object-fit: contain; border-radius: 12px; border: 3px solid #6366f1; display: block; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);">
                        </div>
                        <p style="color: #64748b; font-size: 0.875rem; margin-top: 1rem; font-weight: 500;">
                            <svg style="width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-right: 0.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Face automatically extracted from ID card
                        </p>
                    </div>
                </div>
            `;
            
            // Insert after the grid container
            gridContainer.parentNode.insertBefore(faceRow, gridContainer.nextSibling);
            
            // Reassign faceContainer to the newly created element
            faceContainer = document.getElementById('extracted-face-container');
        }
        
        // Show container and set image (with null check)
        if (faceContainer && faceContainer.style) {
            faceContainer.style.display = 'block';
        }
        
        const faceImage = document.getElementById('extracted-face-image');
        if (faceImage) {
            faceImage.src = faceImageBase64;
            console.log('Face image displayed in UI');
        } else {
            console.error('Face image element not found');
        }
    }

    // Show extracted text for debugging
    function showExtractedText(side, text) {
        // Show debug panel
        const debugPanel = document.getElementById('ocr-debug-panel');
        if (debugPanel) {
            debugPanel.style.display = 'block'; // Use style.display instead of classList
        }
        
        // Create or update debug content
        let content = document.getElementById('ocr-debug-content');
        if (!content) return;
        
        // Show FULL text (not truncated) for debugging
        const sideDiv = document.getElementById(`ocr-debug-${side}`);
        if (sideDiv) {
            sideDiv.innerHTML = `<strong style="color: #6366f1; display: block; margin-bottom: 0.5rem;">${side.toUpperCase()} SIDE OCR TEXT (Full):</strong><pre style="white-space: pre-wrap; word-wrap: break-word; margin: 0; padding: 0.5rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px;">${escapeHtml(text)}</pre>`;
        } else {
            const div = document.createElement('div');
            div.id = `ocr-debug-${side}`;
            div.style.marginBottom = '1.5rem';
            div.style.paddingBottom = '1rem';
            div.style.borderBottom = '2px solid #e2e8f0';
            div.innerHTML = `<strong style="color: #6366f1; display: block; margin-bottom: 0.5rem;">${side.toUpperCase()} SIDE OCR TEXT (Full):</strong><pre style="white-space: pre-wrap; word-wrap: break-word; margin: 0; padding: 0.5rem; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; font-family: monospace; font-size: 0.75rem;">${escapeHtml(text)}</pre>`;
            content.appendChild(div);
        }
        
        console.log(`=== FULL OCR TEXT FOR ${side.toUpperCase()} ===`);
        console.log(text);
        console.log(`=== END OCR TEXT ===`);
    }
    
    // Helper function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Clean OCR text - remove common OCR errors
    function cleanText(text) {
        return text
            .replace(/\s+/g, ' ') // Multiple spaces to single space
            .replace(/[|]/g, '') // Remove pipe characters
            .replace(/[`'"]/g, '') // Remove quotes
            .trim();
    }

    // Convert Arabic numerals to Western numerals
    // Handles both Arabic-Indic (٠-٩) and Persian/Arabic-Indic (۰-۹) digits
    function arabicToWestern(text) {
        // Arabic-Indic digits (U+0660-U+0669)
        const arabicNumerals = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        // Persian/Arabic-Indic digits (U+06F0-U+06F9)
        const persianNumerals = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        const westernNumerals = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        let result = text;
        
        // Convert Arabic-Indic digits
        arabicNumerals.forEach((arabic, index) => {
            result = result.replace(new RegExp(arabic, 'g'), westernNumerals[index]);
        });
        
        // Convert Persian/Arabic-Indic digits
        persianNumerals.forEach((persian, index) => {
            result = result.replace(new RegExp(persian, 'g'), westernNumerals[index]);
        });
        
        return result;
    }

    // Extract number from text (handles both Arabic and Western numerals)
    function extractNumber(text) {
        const converted = arabicToWestern(text);
        const match = converted.match(/[\d]+/g);
        if (match) {
            return match.sort((a, b) => b.length - a.length)[0];
        }
        return '';
    }

    function extractFrontData(cleanedText, originalText) {
        const text = cleanedText;
        const original = originalText;
        
        // Extract name (الاسم) - must stop before "الشهرة" (surname)
        let nameMatch = text.match(/الاسم\s*[:：]\s*([^\n\r]+?)(?=\s*الشهرة|\n|$|اسم\s*الاب|اسم\s*ال[أا]م|ال)/i) || 
                       text.match(/الاسم[:\s]*([^\n\r]+?)(?=\s*الشهرة|\n|$|اسم\s*الاب|اسم\s*ال[أا]م|ال)/i) ||
                       original.match(/الاسم\s*[:：]\s*([^\n\r]+?)(?=\s*الشهرة|\n|$|اسم\s*الاب|اسم\s*ال[أا]م|ال)/i);
        if (nameMatch) {
            let name = nameMatch[1].trim();
            // Remove "الشهرة" if it was accidentally captured
            name = name.replace(/الشهرة\s*/g, '').replace(/[|]/g, '').replace(/\s+/g, ' ').trim();
            
            // Stop at "الشهرة" if it appears in the name
            if (name.includes('الشهرة')) {
                name = name.split('الشهرة')[0].trim();
            }
            
            const arabicParts = name.match(/[\u0600-\u06FF]+/g);
            if (arabicParts && arabicParts.length > 0) {
                // Filter out "الشهرة" from the parts
                const filteredParts = arabicParts.filter(part => part !== 'الشهرة' && !part.includes('الشهرة'));
                if (filteredParts.length > 0) {
                    document.getElementById('name').value = filteredParts.join(' ').trim();
                    console.log('Name extracted:', filteredParts.join(' '));
                } else if (arabicParts.length > 0) {
                    document.getElementById('name').value = arabicParts.join(' ').trim();
                }
            } else if (name.match(/[\u0600-\u06FF]/) && name.length < 30 && !name.includes('الشهرة')) {
                document.getElementById('name').value = name.trim();
            }
        } else {
            console.log('Name not found. Searching for patterns...');
            const nameDebug = text.match(/الاسم.*الشهرة/i) || original.match(/الاسم.*الشهرة/i);
            if (nameDebug) {
                console.log('Found potential name pattern:', nameDebug[0]);
            }
        }
        
        // Extract surname (الشهرة)
        let surnameMatch = text.match(/الشهرة\s*[:：]\s*([^\n\r]+?)(?:\n|$|اسم|محل)/i) ||
                          text.match(/الشهرة[:\s]*([^\n\r]+?)(?=\n|$|اسم|محل|ال)/i) ||
                          original.match(/الشهرة\s*[:：]\s*([^\n\r]+?)(?:\n|$|اسم|محل)/i);
        if (surnameMatch) {
            let surname = surnameMatch[1].trim();
            surname = surname.replace(/[|]/g, '').replace(/\s+/g, ' ').trim();
            const arabicParts = surname.match(/[\u0600-\u06FF]+/g);
            if (arabicParts && arabicParts.length > 0) {
                document.getElementById('surname').value = arabicParts.join(' ').trim();
            } else if (surname.match(/[\u0600-\u06FF]/) && surname.length < 30) {
                document.getElementById('surname').value = surname.trim();
            }
        }
        
        // Extract father's name (اسم الأب) - stop before "اسم الأم" or "اسم الام"
        let fatherMatch = text.match(/اسم\s*الاب\s*[:：]\s*([^\n\r]+?)(?=\s*اسم\s*ال[أا]م|اسم\s*الام|\n|$|محل)/i) ||
                         text.match(/اسم\s*الأب\s*[:：]\s*([^\n\r]+?)(?=\s*اسم\s*ال[أا]م|اسم\s*الام|\n|$)/i) ||
                         original.match(/اسم\s*الاب\s*[:：]\s*([^\n\r]+?)(?=\s*اسم\s*ال[أا]م|اسم\s*الام|\n|$|محل)/i) ||
                         text.match(/اسم\s*الاب[:\s]*([^\n\r]+?)(?=\s*اسم\s*ال[أا]م|اسم\s*الام|\n|$|محل|ال)/i);
        if (fatherMatch) {
            let father = fatherMatch[1].trim();
            // Remove any trailing "الام" or "الأم" that might have been captured
            father = father.replace(/\s*ال[أا]م\s*.*$/, '').replace(/\s*الام\s*.*$/, '');
            father = father.replace(/[|]/g, '').replace(/\s+/g, ' ').trim();
            const arabicParts = father.match(/[\u0600-\u06FF]+/g);
            if (arabicParts && arabicParts.length > 0) {
                document.getElementById('father_name').value = arabicParts.join(' ').trim();
            } else if (father.match(/[\u0600-\u06FF]/) && father.length < 30) {
                document.getElementById('father_name').value = father.trim();
            }
        }
        
        // Extract mother's name (اسم الأم) - look for "اسم الأم" or "اسم الام" with optional "وشهرتها"
        // IMPORTANT: OCR sometimes shows "الام وشهرتها" without "اسم" prefix
        // Try multiple patterns to handle different OCR variations
        let motherMatch = 
            // Pattern 1: "الام وشهرتها : لطيفه البخاري" (without "اسم" - most common in OCR)
            text.match(/ال[أا]م\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/ال[أا]م\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 2: "الام وشهرتها : لطيفه البخاري" (without "اسم")
            text.match(/الام\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/الام\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 3: "اسم الام وشهرتها : لطيفه البخاري" (with "اسم")
            text.match(/اسم\s*ال[أا]م\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/اسم\s*ال[أا]م\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 4: "اسم الام وشهرتها : لطيفه البخاري" (with "اسم")
            text.match(/اسم\s*الام\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/اسم\s*الام\s*وشهرتها\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 5: "اسم الأم : لطيفه البخاري" (without وشهرتها)
            text.match(/اسم\s*ال[أا]م\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/اسم\s*ال[أا]م\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 6: "اسم الام : لطيفه البخاري" (without وشهرتها)
            text.match(/اسم\s*الام\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            original.match(/اسم\s*الام\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
            // Pattern 7: More flexible - any variation with or without وشهرتها
            text.match(/اسم\s*ال[أا]م[:\s]*(?:وشهرتها)?[:\s]*([^\n\r]+?)(?=\n|$|محل|ال)/i) ||
            text.match(/اسم\s*الام[:\s]*(?:وشهرتها)?[:\s]*([^\n\r]+?)(?=\n|$|محل|ال)/i) ||
            original.match(/اسم\s*ال[أا]م[:\s]*(?:وشهرتها)?[:\s]*([^\n\r]+?)(?=\n|$|محل|ال)/i) ||
            original.match(/اسم\s*الام[:\s]*(?:وشهرتها)?[:\s]*([^\n\r]+?)(?=\n|$|محل|ال)/i);
        
        if (motherMatch) {
            let mother = motherMatch[1].trim();
            console.log('Mother name raw match:', mother);
            
            // Clean up OCR errors
            mother = mother.replace(/Wes\s*/gi, '').replace(/\s*3\s*/g, ' ').replace(/[|©\[\]\u200E\u200F]/g, '').replace(/\s+/g, ' ').trim();
            
            // Extract Arabic words
            const arabicWords = mother.match(/[\u0600-\u06FF]+/g) || [];
            const englishWords = mother.match(/[A-Za-z]{2,}/g) || [];
            const allWords = [...arabicWords, ...englishWords];
            
            console.log('Mother name extracted words:', allWords);
            
            if (allWords.length > 0) {
                const motherName = allWords.join(' ').trim();
                document.getElementById('mother_name').value = motherName;
                console.log('Mother name set to:', motherName);
            } else if (mother.trim().length > 0 && mother.trim().length < 50) {
                const cleaned = mother.replace(/[^\u0600-\u06FF\sA-Za-z]/g, '').trim();
                if (cleaned.length > 0) {
                    document.getElementById('mother_name').value = cleaned;
                    console.log('Mother name set to (cleaned):', cleaned);
                }
            }
        } else {
            console.log('Mother name not found with standard patterns. Trying fallback...');
            
            // Fallback: Look for text after father's name that might contain mother's name
            // Sometimes OCR puts them together like "حسن الام وشهرتها لطيفه البخاري"
            const fatherField = document.getElementById('father_name').value;
            if (fatherField) {
                // Check if father's name field contains mother's name (common OCR error)
                const combinedMatch = original.match(/اسم\s*الاب\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
                                     text.match(/اسم\s*الاب\s*[:：]\s*([^\n\r]+?)(?:\n|$|محل)/i);
                
                if (combinedMatch) {
                    const combinedText = combinedMatch[1];
                    // Try to extract mother's name from combined text
                    // Look for "الام" or "الأم" followed by "وشهرتها" and then the name
                    const motherInCombined = combinedText.match(/ال[أا]م\s*وشهرتها\s*[:：]?\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
                                           combinedText.match(/الام\s*وشهرتها\s*[:：]?\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
                                           combinedText.match(/ال[أا]م\s*وشهرتها\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
                                           combinedText.match(/الام\s*وشهرتها\s*([^\n\r]+?)(?:\n|$|محل)/i);
                    
                    if (motherInCombined) {
                        let mother = motherInCombined[1].trim();
                        mother = mother.replace(/Wes\s*/gi, '').replace(/\s*3\s*/g, ' ').replace(/[|©\[\]\u200E\u200F]/g, '').replace(/\s+/g, ' ').trim();
                        const arabicWords = mother.match(/[\u0600-\u06FF]+/g) || [];
                        if (arabicWords.length > 0) {
                            document.getElementById('mother_name').value = arabicWords.join(' ').trim();
                            console.log('Mother name extracted from combined text:', arabicWords.join(' '));
                        }
                    } else {
                        // Try to split: if text contains both father and mother, extract mother part
                        // Pattern: "حسن الام وشهرتها لطيفه البخاري"
                        const splitMatch = combinedText.match(/([^\s]+)\s+ال[أا]م\s*وشهرتها\s*([^\n\r]+?)(?:\n|$|محل)/i) ||
                                         combinedText.match(/([^\s]+)\s+الام\s*وشهرتها\s*([^\n\r]+?)(?:\n|$|محل)/i);
                        if (splitMatch && splitMatch[2]) {
                            let mother = splitMatch[2].trim();
                            mother = mother.replace(/Wes\s*/gi, '').replace(/\s*3\s*/g, ' ').replace(/[|©\[\]\u200E\u200F]/g, '').replace(/\s+/g, ' ').trim();
                            const arabicWords = mother.match(/[\u0600-\u06FF]+/g) || [];
                            if (arabicWords.length > 0) {
                                document.getElementById('mother_name').value = arabicWords.join(' ').trim();
                                console.log('Mother name extracted from split text:', arabicWords.join(' '));
                            }
                        }
                    }
                }
            }
            
            // Debug: try to find any mention of mother
            const motherDebug = text.match(/اسم.*[أا]م.*[:：]/i) || original.match(/اسم.*[أا]م.*[:：]/i);
            if (motherDebug) {
                console.log('Found potential mother name pattern:', motherDebug[0]);
            }
        }
        
        // Extract place of birth (محل الولادة)
        let placeMatch = text.match(/محل\s*ال[ؤو]لادة\s*[:：]\s*([^\n\r]+?)(?:\n|$|تاريخ|IREEVRR)/i) ||
                        text.match(/محل\s*ال[ؤو]لادة[:\s]*([^\n\r]+?)(?=\n|$|تاريخ|IREEVRR)/i) ||
                        original.match(/محل\s*ال[ؤو]لادة\s*[:：]\s*([^\n\r]+?)(?:\n|$|تاريخ|IREEVRR)/i);
        if (placeMatch) {
            let place = placeMatch[1].trim();
            place = place.replace(/IREEVRR.*$/i, '').replace(/FERRER.*$/i, '').replace(/PIF.*$/i, '').trim();
            place = place.replace(/([\u0600-\u06FF]+)\s+ك([\u0600-\u06FF]+)/, '$1ك$2');
            place = place.replace(/([\u0600-\u06FF]+)([A-Za-z]+)/g, '$1 $2');
            const arabicWords = place.match(/[\u0600-\u06FF]+/g) || [];
            const englishWords = place.match(/[A-Za-z]{3,}/g) || [];
            const allWords = [...arabicWords, ...englishWords];
            if (allWords.length > 0) {
                document.getElementById('place_of_birth').value = allWords.join(' ').trim();
            } else {
                const cleaned = place.replace(/[^\u0600-\u06FF\sA-Za-z]/g, '').trim();
                if (cleaned.length > 0 && cleaned.length < 50) {
                    document.getElementById('place_of_birth').value = cleaned;
                }
            }
        }
        
        // Extract date of birth (تاريخ الولادة)
        let dobMatch = text.match(/تاريخ\s*ال[ؤو]لادة\s*[:：]?\s*([\d٠-٩\/\-]{6,15})/i) ||
                       text.match(/تاريخ\s*ال[ؤو]لادة[:\s]*([\d٠-٩\/\-]{6,15})/i) ||
                       original.match(/تاريخ\s*ال[ؤو]لادة\s*[:：]?\s*([\d٠-٩\/\-]{6,15})/i);
        if (!dobMatch) {
            dobMatch = text.match(/([\d٠-٩]{4}[\/\-][\d٠-٩]{1,2}[\/\-][\d٠-٩]{1,2})/) ||
                      original.match(/([\d٠-٩]{4}[\/\-][\d٠-٩]{1,2}[\/\-][\d٠-٩]{1,2})/);
        }
        if (dobMatch) {
            let dob = arabicToWestern(dobMatch[1].trim());
            dob = dob.replace(/[^\d٠-٩\/\-]/g, '');
            dob = arabicToWestern(dob);
            if (dob.length >= 6) {
                document.getElementById('date_of_birth').value = dob;
            }
        }
        
        // Extract ID number (رقم الهوية)
        // Priority: Look for 12-digit numbers first, then 8-15 digit numbers
        let idMatch = null;
        
        console.log('Extracting ID number...');
        console.log('Text sample:', text.substring(0, 300));
        console.log('Original sample:', original.substring(0, 300));
        
        // Pattern 1: Look for exactly 12-digit numbers (common format)
        const twelveDigitNumbers = original.match(/[\d٠-٩]{12}/g);
        if (twelveDigitNumbers && twelveDigitNumbers.length > 0) {
            console.log('Found 12-digit numbers:', twelveDigitNumbers);
            // Prefer numbers between date of birth and "بطاقة هوية"
            const contextNumbers = [];
            twelveDigitNumbers.forEach(num => {
                const numIndex = original.indexOf(num);
                const beforeText = original.substring(Math.max(0, numIndex - 200), numIndex);
                const afterText = original.substring(numIndex + num.length, Math.min(original.length, numIndex + num.length + 200));
                if (beforeText.match(/تاريخ\s*الولادة|١٩٨٠|1980|2003|2009/i) && 
                    afterText.match(/بطاقة\s*هوية/i)) {
                    contextNumbers.push(num);
                }
            });
            if (contextNumbers.length > 0) {
                idMatch = [null, contextNumbers[0]];
                console.log('Using 12-digit number in context:', contextNumbers[0]);
            } else {
                idMatch = [null, twelveDigitNumbers[0]];
                console.log('Using first 12-digit number:', twelveDigitNumbers[0]);
            }
        }
        
        // Pattern 2: Direct match with "رقم الهوية" label
        if (!idMatch) {
            idMatch = text.match(/رقم\s*الهوية\s*[:：]?\s*([\d٠-٩]{8,15})/i) ||
                     text.match(/رقم\s*الهوية[:\s]*([\d٠-٩]{8,15})/i) ||
                     original.match(/رقم\s*الهوية\s*[:：]?\s*([\d٠-٩]{8,15})/i);
        }
        
        // Pattern 3: Find standalone numbers between date and "بطاقة هوية"
        if (!idMatch) {
            const allNumbers = original.match(/[\d٠-٩]{8,15}/g);
            if (allNumbers && allNumbers.length > 0) {
                console.log('Found numbers:', allNumbers);
                const contextNumbers = [];
                allNumbers.forEach(num => {
                    const numIndex = original.indexOf(num);
                    const beforeText = original.substring(Math.max(0, numIndex - 200), numIndex);
                    const afterText = original.substring(numIndex + num.length, Math.min(original.length, numIndex + num.length + 200));
                    // Check if it's between date of birth and بطاقة هوية
                    if (beforeText.match(/تاريخ\s*الولادة|١٩٨٠|1980|2003|2009/i) && 
                        afterText.match(/بطاقة\s*هوية/i)) {
                        contextNumbers.push(num);
                    }
                });
                if (contextNumbers.length > 0) {
                    // Prefer longer numbers
                    const longest = contextNumbers.sort((a, b) => {
                        const aLen = a.replace(/[^\d٠-٩]/g, '').length;
                        const bLen = b.replace(/[^\d٠-٩]/g, '').length;
                        return bLen - aLen;
                    })[0];
                    idMatch = [null, longest];
                    console.log('Using context-matched number:', longest);
                } else {
                    // Use longest number found
                    const sorted = allNumbers.sort((a, b) => {
                        const aLen = a.replace(/[^\d٠-٩]/g, '').length;
                        const bLen = b.replace(/[^\d٠-٩]/g, '').length;
                        return bLen - aLen;
                    });
                    idMatch = [null, sorted[0]];
                    console.log('Using longest number:', sorted[0]);
                }
            }
        }
        
        // Pattern 4: Fallback - any 8-15 digit number
        if (!idMatch) {
            const mixedNumbers = original.match(/[0-9٠-٩]{8,}[A-Za-z]?[0-9٠-٩]{1,}/g) ||
                                original.match(/[A-Za-z]{2,}[0-9٠-٩]{8,}/g);
            if (mixedNumbers && mixedNumbers.length > 0) {
                const longest = mixedNumbers.sort((a, b) => {
                    const aDigits = a.replace(/[^\d٠-٩]/g, '').length;
                    const bDigits = b.replace(/[^\d٠-٩]/g, '').length;
                    return bDigits - aDigits;
                })[0];
                const digitsOnly = longest.replace(/[^\d٠-٩]/g, '');
                if (digitsOnly.length >= 8) {
                    idMatch = [null, digitsOnly];
                }
            }
        }
        
        if (idMatch && idMatch[1]) {
            let rawId = idMatch[1].trim();
            console.log('Raw ID match:', rawId);
            
            // Convert Arabic/Persian numerals to Western
            let idNum = arabicToWestern(rawId);
            console.log('After arabicToWestern:', idNum);
            
            // Remove all non-digit characters
            idNum = idNum.replace(/[^\d]/g, '');
            console.log('Final ID number:', idNum, 'Length:', idNum.length);
            
            // Verify conversion for debugging
            if (rawId.includes('٢') || rawId.includes('٦') || rawId.includes('٠') || rawId.includes('٧') || rawId.includes('٣') || rawId.includes('٩')) {
                console.log('Arabic numerals detected, converted to:', idNum);
            }
            
            if (idNum.length >= 8 && idNum.length <= 15) {
                const idField = document.getElementById('id_number');
                if (idField) {
                    idField.value = idNum;
                    console.log('✓ ID number set:', idNum);
                } else {
                    console.error('ID number field not found!');
                }
            } else {
                console.warn('ID number length invalid:', idNum.length);
            }
        } else {
            console.warn('Could not extract ID number');
        }
    }

    function extractBackData(cleanedText, originalText) {
        const text = cleanedText;
        const original = originalText;
        
        // Extract gender (الجنس)
        let genderMatch = text.match(/الجنس\s*[:：]\s*([^\n\r]+?)(?:\n|$|الوضع)/i) ||
                         text.match(/الجنس[:\s]*([^\n\r]+?)(?=\n|$|الوضع)/i) ||
                         original.match(/الجنس\s*[:：]\s*([^\n\r]+?)(?:\n|$|الوضع)/i) ||
                         text.match(/(أنثى|ذكر|رجل|امرأة)/i) ||
                         original.match(/(أنثى|ذكر|رجل|امرأة)/i);
        if (genderMatch) {
            let gender = genderMatch[1] || genderMatch[0];
            gender = gender.replace(/[|]/g, '').trim();
            const genderWord = gender.match(/(أنثى|ذكر|رجل|امرأة)/i);
            if (genderWord) {
                document.getElementById('gender').value = genderWord[1];
            } else if (gender.length > 0 && gender.length < 20) {
                const arabicOnly = gender.match(/[\u0600-\u06FF]+/)?.[0];
                if (arabicOnly) {
                    document.getElementById('gender').value = arabicOnly;
                }
            }
        }
        
        // Extract marital status (الوضع العائلي)
        let maritalMatch = text.match(/الوضع\s*العائلي\s*[:：]\s*([^\n\r]+?)(?:\n|$|رقم)/i) ||
                          text.match(/الوضع\s*العائلي[:\s]*([^\n\r]+?)(?=\n|$|رقم|سيف)/i) ||
                          original.match(/الوضع\s*العائلي\s*[:：]\s*([^\n\r]+?)(?:\n|$|رقم)/i) ||
                          text.match(/(متأهلة|متزوجة|أعزب|عزباء|مطلق|مطلقة)/i) ||
                          original.match(/(متأهلة|متزوجة|أعزب|عزباء|مطلق|مطلقة)/i);
        if (maritalMatch) {
            let marital = maritalMatch[1] || maritalMatch[0];
            marital = marital.replace(/[|]/g, '').trim();
            const statusMatch = marital.match(/(متأهلة|متزوجة|أعزب|عزباء|مطلق|مطلقة)/i);
            if (statusMatch) {
                document.getElementById('marital_status').value = statusMatch[1];
            } else if (marital.length > 0 && marital.length < 30) {
                const arabicOnly = marital.match(/[\u0600-\u06FF]+/)?.[0];
                if (arabicOnly) {
                    document.getElementById('marital_status').value = arabicOnly;
                }
            }
        }
        
        // Extract husband's name (اسم الزوج)
        let husbandMatch = text.match(/متأهلة\s*من\s*([^\n\r]+?)(?:\n|$|رقم|سجل)/i) ||
                          text.match(/متأهلةمن\s*([^\n\r]+?)(?:\n|$|رقم|سجل)/i) ||
                          original.match(/متأهلةمن\s*([^\n\r]+?)(?:\n|$|رقم|سجل)/i) ||
                          text.match(/من\s*([^\n\r]+?)(?:\n|$|رقم|سجل)/i);
        if (husbandMatch) {
            let husband = husbandMatch[1] || '';
            husband = husband.replace(/[|]/g, '').trim();
            husband = husband.replace(/([\u0600-\u06FF]+)\s+([\u0600-\u06FF])$/, '$1$2');
            husband = husband.replace(/([\u0600-\u06FF]{3,})([\u0600-\u06FF]{2,})/g, '$1 $2');
            const arabicWords = husband.match(/[\u0600-\u06FF]+/g);
            if (arabicWords && arabicWords.length > 0) {
                document.getElementById('husband_name').value = arabicWords.join(' ').trim();
            } else {
                const arabicOnly = husband.match(/[\u0600-\u06FF\s]+/)?.[0] || husband;
                if (arabicOnly && arabicOnly.trim().length > 0 && arabicOnly.trim().length < 30) {
                    document.getElementById('husband_name').value = arabicOnly.trim();
                }
            }
        }
        
        // Extract registration number (رقم السجل)
        // Handle both Arabic-Indic (٠-٩) and Persian/Arabic-Indic (۰-۹) digits
        let regMatch = text.match(/رقم\s*السجل\s*[:：]?\s*([\d٠-٩۰-۹\s]{2,10})/i) ||
                      text.match(/رقم\s*السجل[:\s]*([\d٠-٩۰-۹\s]{2,10})/i) ||
                      original.match(/رقم\s*السجل\s*[:：]?\s*([\d٠-٩۰-۹\s]{2,10})/i) ||
                      text.match(/رقم\s*السجل[:\s]*([\u0660-\u0669\u06F0-\u06F9\d\s]{2,10})/i) ||
                      original.match(/رقم\s*السجل[:\s]*([\u0660-\u0669\u06F0-\u06F9\d\s]{2,10})/i);
        
        if (regMatch) {
            let regNum = arabicToWestern(regMatch[1].trim());
            regNum = regNum.replace(/[""\u200E\u200F\s]/g, '').replace(/[^\d]/g, '');
            console.log('Registration number match found:', regMatch[1], '-> converted:', regNum);
            if (regNum.length >= 2 && regNum.length <= 8) {
                document.getElementById('registration_number').value = regNum;
            }
        } else {
            // Fallback 1: look for numbers after "رقم السجل" or "سجل"
            const afterSijil = text.split(/رقم\s*السجل|سجل/i);
            if (afterSijil.length > 1) {
                const afterText = afterSijil[1].substring(0, 30);
                console.log('Looking for registration number after "رقم السجل":', afterText);
                // Try to find numbers (including Arabic and Persian digits)
                const numMatch = afterText.match(/([\d٠-٩۰-۹]{2,8})/);
                if (numMatch) {
                    let regNum = arabicToWestern(numMatch[1].trim());
                    regNum = regNum.replace(/[^\d]/g, '');
                    console.log('Registration number from fallback 1:', numMatch[1], '-> converted:', regNum);
                    if (regNum.length >= 2 && regNum.length <= 8) {
                        document.getElementById('registration_number').value = regNum;
                    }
                }
            }
            
            // Fallback 2: look for "رقم السجل:" followed by any characters (more flexible)
            if (!document.getElementById('registration_number').value) {
                const sijilPattern = /رقم\s*السجل\s*[:：]\s*([^\s\n]{1,15})/i;
                const sijilMatch = text.match(sijilPattern) || original.match(sijilPattern);
                if (sijilMatch) {
                    let regNum = arabicToWestern(sijilMatch[1].trim());
                    regNum = regNum.replace(/[^\d]/g, '');
                    console.log('Registration number from fallback 2:', sijilMatch[1], '-> converted:', regNum);
                    if (regNum.length >= 2 && regNum.length <= 8) {
                        document.getElementById('registration_number').value = regNum;
                    }
                }
            }
            
            // Fallback 3: look for any 2-8 digit number near "سجل"
            if (!document.getElementById('registration_number').value) {
                const sijilIndex = text.indexOf('سجل');
                const sijilIndexOrig = sijilIndex === -1 ? original.indexOf('سجل') : sijilIndex;
                if (sijilIndexOrig !== -1) {
                    const context = sijilIndex !== -1 
                        ? text.substring(Math.max(0, sijilIndex - 10), sijilIndex + 30)
                        : original.substring(Math.max(0, sijilIndexOrig - 10), sijilIndexOrig + 30);
                    const numMatch = context.match(/([\d٠-٩۰-۹]{2,8})/);
                    if (numMatch) {
                        let regNum = arabicToWestern(numMatch[1].trim());
                        regNum = regNum.replace(/[^\d]/g, '');
                        console.log('Registration number from fallback 3:', numMatch[1], '-> converted:', regNum);
                        if (regNum.length >= 2 && regNum.length <= 8) {
                            document.getElementById('registration_number').value = regNum;
                        }
                    }
                }
            }
        }
        
        // Extract neighborhood (المحلة أو القرية)
        let neighborhoodMatch = text.match(/المحلة\s*أو\s*القرية\s*[:：]\s*([^\n\r]+?)(?:\n|$|المحافظة|تاريخ)/i) ||
                               text.match(/المحلة\s*أو\s*القرية[:\s]*([^\n\r]+?)(?=\n|$|المحافظة|تاريخ)/i) ||
                               original.match(/المحلة\s*أو\s*القرية\s*[:：]\s*([^\n\r]+?)(?:\n|$|المحافظة|تاريخ)/i);
        if (neighborhoodMatch) {
            let neighborhood = neighborhoodMatch[1].trim();
            neighborhood = neighborhood.replace(/^[A-Z]\s*/, '');
            neighborhood = neighborhood.replace(/[\u200E\u200F]/g, '').trim();
            neighborhood = neighborhood.replace(/\s+\d+$/, '').trim();
            const arabicWords = neighborhood.match(/[\u0600-\u06FF]+/g);
            if (arabicWords && arabicWords.length > 0) {
                document.getElementById('neighborhood').value = arabicWords.join(' ').trim();
            } else {
                const arabicOnly = neighborhood.match(/[\u0600-\u06FF\s]+/)?.[0] || neighborhood;
                if (arabicOnly && arabicOnly.trim().length > 0 && arabicOnly.trim().length < 50) {
                    document.getElementById('neighborhood').value = arabicOnly.trim();
                }
            }
        }
        
        // Extract governorate (المحافظة)
        let governorateMatch = text.match(/المحافظة\s*[:：]\s*([^\n\r]+?)(?:\n|$|القضاء)/i) ||
                              text.match(/المحافظة[:\s]*([^\n\r]+?)(?=\n|$|القضاء)/i) ||
                              original.match(/المحافظة\s*[:：]\s*([^\n\r]+?)(?:\n|$|القضاء)/i);
        if (governorateMatch) {
            let governorate = governorateMatch[1].trim();
            governorate = governorate.replace(/^[A-Z]\s*/, '').replace(/\s+\d+$/, '').trim();
            const arabicWords = governorate.match(/[\u0600-\u06FF]+/g);
            if (arabicWords && arabicWords.length > 0) {
                document.getElementById('governorate').value = arabicWords.join(' ').trim();
            } else {
                const arabicOnly = governorate.match(/[\u0600-\u06FF\s]+/)?.[0] || governorate;
                if (arabicOnly && arabicOnly.trim().length > 0 && arabicOnly.trim().length < 30) {
                    document.getElementById('governorate').value = arabicOnly.trim();
                }
            }
        }
        
        // Extract district (القضاء)
        let districtMatch = text.match(/القضاء\s*[:：]\s*([^\n\r]+?)(?:\n|$|تاريخ|فئة)/i) ||
                           text.match(/القضاء[:\s]*([^\n\r]+?)(?=\n|$|تاريخ|فئة)/i) ||
                           original.match(/القضاء\s*[:：]\s*([^\n\r]+?)(?:\n|$|تاريخ|فئة)/i);
        if (districtMatch) {
            let district = districtMatch[1].trim();
            district = district.replace(/\s+\d+.*$/, '').replace(/[^\u0600-\u06FF\s]/g, '').trim();
            const arabicWords = district.match(/[\u0600-\u06FF]+/g);
            if (arabicWords && arabicWords.length > 0) {
                document.getElementById('district').value = arabicWords.join(' ').trim();
            } else if (district.length > 0 && district.length < 30) {
                document.getElementById('district').value = district;
            }
        } else {
            const governorate = document.getElementById('governorate').value;
            if (governorate && governorate.includes('بيروت')) {
                document.getElementById('district').value = 'بيروت';
            }
        }
        
        // Extract date of issue (تاريخ الإصدار)
        // Try multiple patterns to handle different OCR variations
        let issueMatch = 
            // Pattern 1: "تاريخ الإصدار : ٢٠٠٧/٠٢/٢٤" (with space before colon)
            text.match(/تاريخ\s*الإصدار\s*[:：]\s*([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            original.match(/تاريخ\s*الإصدار\s*[:：]\s*([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            // Pattern 2: "تاريخ الإصدار: ٢٠٠٧/٠٢/٢٤" (no space before colon)
            text.match(/تاريخ\s*الإصدار[:：]([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            original.match(/تاريخ\s*الإصدار[:：]([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            // Pattern 3: More flexible spacing
            text.match(/تاريخ\s*الإصدار[:\s]*([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            original.match(/تاريخ\s*الإصدار[:\s]*([\d٠-٩۰-۹\/\-]{6,15})/i) ||
            // Pattern 4: Look for date pattern after "تاريخ الإصدار" (YYYY/MM/DD or YYYY-MM-DD)
            text.match(/تاريخ\s*الإصدار[^\d٠-٩۰-۹]*([\d٠-٩۰-۹]{4}[\/\-][\d٠-٩۰-۹]{1,2}[\/\-][\d٠-٩۰-۹]{1,2})/i) ||
            original.match(/تاريخ\s*الإصدار[^\d٠-٩۰-۹]*([\d٠-٩۰-۹]{4}[\/\-][\d٠-٩۰-۹]{1,2}[\/\-][\d٠-٩۰-۹]{1,2})/i) ||
            // Pattern 5: Very flexible - any date pattern near "تاريخ الإصدار"
            text.match(/تاريخ\s*الإصدار[^\n\r]{0,30}([\d٠-٩۰-۹]{4}[\/\-][\d٠-٩۰-۹]{1,2}[\/\-][\d٠-٩۰-۹]{1,2})/i) ||
            original.match(/تاريخ\s*الإصدار[^\n\r]{0,30}([\d٠-٩۰-۹]{4}[\/\-][\d٠-٩۰-۹]{1,2}[\/\-][\d٠-٩۰-۹]{1,2})/i);
        
        if (issueMatch) {
            let issueDate = arabicToWestern(issueMatch[1].trim());
            issueDate = issueDate.replace(/[^\d٠-٩۰-۹\/\-]/g, '');
            issueDate = arabicToWestern(issueDate);
            console.log('Date of issue extracted:', issueDate);
            if (issueDate.length >= 6) {
                // Format as YYYY-MM-DD if it's in YYYY/MM/DD format
                if (issueDate.includes('/')) {
                    const parts = issueDate.split('/');
                    if (parts.length === 3) {
                        const year = parts[0].padStart(4, '0');
                        const month = parts[1].padStart(2, '0');
                        const day = parts[2].padStart(2, '0');
                        issueDate = `${year}-${month}-${day}`;
                    }
                }
                document.getElementById('date_of_issue').value = issueDate;
                console.log('Date of issue set to:', issueDate);
            }
        } else {
            console.log('Date of issue not found. Searching for patterns...');
            const issueDebug = text.match(/تاريخ.*إصدار/i) || original.match(/تاريخ.*إصدار/i);
            if (issueDebug) {
                console.log('Found potential date of issue pattern:', issueDebug[0]);
            }
        }
        
        // Extract blood type (فئة الدم)
        // Handle both formats: A+ and +A, and also handle Arabic-Indic numerals that might be OCR errors
        let bloodMatch = 
            // Pattern 1: "فئة الدم : A+" (with space before colon)
            text.match(/فئة\s*الدم\s*[:：]\s*([\+\-]?[ABO][\+\-]?)/i) ||
            original.match(/فئة\s*الدم\s*[:：]\s*([\+\-]?[ABO][\+\-]?)/i) ||
            // Pattern 2: "فئة الدم: A+" (no space before colon)
            text.match(/فئة\s*الدم\s*[:：]\s*([\+\-]?[ABO][\+\-]?)/i) ||
            original.match(/فئة\s*الدم\s*[:：]\s*([\+\-]?[ABO][\+\-]?)/i) ||
            // Pattern 3: More flexible spacing
            text.match(/فئة\s*الدم[:\s]*([\+\-]?[ABO][\+\-]?)/i) ||
            original.match(/فئة\s*الدم[:\s]*([\+\-]?[ABO][\+\-]?)/i) ||
            // Pattern 4: "فئة الدم A+" (no colon)
            text.match(/فئة\s*الدم\s+([\+\-]?[ABO][\+\-]?)(?=\s|$|\n)/i) ||
            original.match(/فئة\s*الدم\s+([\+\-]?[ABO][\+\-]?)(?=\s|$|\n)/i) ||
            // Pattern 5: Look for blood type after "فئة الدم"
            text.match(/فئة\s*الدم[^\w]*([ABO][\+\-])(?=\s|$|\n)/i) ||
            original.match(/فئة\s*الدم[^\w]*([ABO][\+\-])(?=\s|$|\n)/i) ||
            // Pattern 6: Fallback - find any A+, B+, O+, A-, B-, O- near "فئة الدم"
            text.match(/فئة\s*الدم[^\n\r]{0,20}([ABO][\+\-])/i) ||
            original.match(/فئة\s*الدم[^\n\r]{0,20}([ABO][\+\-])/i) ||
            // Pattern 7: Very flexible - any A+, B+, O+ pattern
            text.match(/([ABO][\+\-])(?=\s|$|\n)/i) ||
            original.match(/([ABO][\+\-])(?=\s|$|\n)/i) ||
            text.match(/([\+\-][ABO])(?=\s|$|\n)/i) ||
            original.match(/([\+\-][ABO])(?=\s|$|\n)/i);
        
        if (bloodMatch) {
            let bloodType = bloodMatch[1].trim().toUpperCase();
            console.log('Blood type raw match:', bloodType);
            
            // Normalize format: convert +A to A+, -A to A-
            if (bloodType.match(/^[\+\-][ABO]$/)) {
                // Format is +A or -A, convert to A+ or A-
                const sign = bloodType.charAt(0);
                const letter = bloodType.charAt(1);
                bloodType = letter + sign;
            }
            bloodType = bloodType.replace(/[^\+\-ABO]/g, '');
            if (bloodType.match(/^[ABO][\+\-]?$/) || bloodType.match(/^[\+\-][ABO]$/)) {
                // Final normalization
                if (bloodType.match(/^[\+\-][ABO]$/)) {
                    const sign = bloodType.charAt(0);
                    const letter = bloodType.charAt(1);
                    bloodType = letter + sign;
                }
                document.getElementById('blood_type').value = bloodType;
                console.log('Blood type set to:', bloodType);
            } else {
                console.log('Blood type format invalid:', bloodType);
            }
        } else {
            console.log('Blood type not found. Searching for patterns...');
            const bloodDebug = text.match(/فئة.*دم/i) || original.match(/فئة.*دم/i);
            if (bloodDebug) {
                console.log('Found potential blood type pattern:', bloodDebug[0]);
                // Try to find any blood type pattern in the context
                const context = text.substring(Math.max(0, text.indexOf('فئة') - 10), text.indexOf('فئة') + 50) ||
                               original.substring(Math.max(0, original.indexOf('فئة') - 10), original.indexOf('فئة') + 50);
                console.log('Context around "فئة الدم":', context);
            }
        }
    }

    // Setup both dropzones
    console.log('Setting up front dropzone...');
    setupDropzone(frontDropzone, frontInput, frontPreview, frontImage, frontPlaceholder, frontLoading, 'front');
    console.log('Setting up back dropzone...');
    setupDropzone(backDropzone, backInput, backPreview, backImage, backPlaceholder, backLoading, 'back');
    console.log('Drag and drop setup complete!');

    // Clear all button
    const clearBtn = document.getElementById('clear-all');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            // Clear images
            if (frontPreview && frontPreview.style) frontPreview.style.display = 'none';
            if (frontPlaceholder && frontPlaceholder.style) frontPlaceholder.style.display = 'block';
            if (frontInput) frontInput.value = '';
            if (frontLoading && frontLoading.style) frontLoading.style.display = 'none';
            
            if (backPreview && backPreview.style) backPreview.style.display = 'none';
            if (backPlaceholder && backPlaceholder.style) backPlaceholder.style.display = 'block';
            if (backInput) backInput.value = '';
            if (backLoading && backLoading.style) backLoading.style.display = 'none';
            
            // Hide extracted face container
            const faceContainer = document.getElementById('extracted-face-container');
            if (faceContainer && faceContainer.style) {
                faceContainer.style.display = 'none';
            }
            
            // Clear extracted face image
            window.extractedFaceImage = null;
            
            // Clear all form fields
            document.querySelectorAll('#id-data-form input').forEach(input => {
                input.value = '';
            });
            
            // Hide debug panel
            const debugPanel = document.getElementById('ocr-debug-panel');
            if (debugPanel && debugPanel.style) {
                debugPanel.style.display = 'none';
            }
        });
    }

    // Form submission
    const form = document.getElementById('id-data-form');
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitButton = form.querySelector('button[type="submit"]');
            const originalButtonText = submitButton.textContent;
            submitButton.disabled = true;
            submitButton.textContent = 'Saving...';

            const formData = new FormData(e.target);
            
            // Get front image as base64 if available
            const frontImage = document.getElementById('front-image');
            if (frontImage && frontImage.src && frontImage.src.startsWith('data:')) {
                formData.append('front_image', frontImage.src);
            }
            
            // Convert date fields to proper format
            const dateOfBirth = formData.get('date_of_birth');
            if (dateOfBirth) {
                const date = new Date(dateOfBirth.replace(/\//g, '-'));
                if (!isNaN(date.getTime())) {
                    formData.set('date_of_birth', date.toISOString().split('T')[0]);
                }
            }
            
            const dateOfIssue = formData.get('date_of_issue');
            if (dateOfIssue) {
                const date = new Date(dateOfIssue.replace(/\//g, '-'));
                if (!isNaN(date.getTime())) {
                    formData.set('date_of_issue', date.toISOString().split('T')[0]);
                }
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                if (!csrfToken) {
                    throw new Error('CSRF token not found. Please refresh the page.');
                }
                
                console.log('Submitting form data...');
                const response = await fetch('/admin/id-reader', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text.substring(0, 500));
                    showToast('Server error. Please check the console for details.', 'error');
                    return;
                }

                const data = await response.json();
                console.log('Response data:', data);

                if (response.ok && data.success) {
                    console.log('Save successful! User ID:', data.user_id);
                    showToast('ID data saved successfully!', 'success');
                    
                    // Clear form after 1 second, then redirect to citizens
                    setTimeout(() => {
                        form.reset();
                        // Clear images
                        if (frontPreview && frontPreview.style) frontPreview.style.display = 'none';
                        if (frontPlaceholder && frontPlaceholder.style) frontPlaceholder.style.display = 'block';
                        if (frontInput) frontInput.value = '';
                        if (frontLoading && frontLoading.style) frontLoading.style.display = 'none';
                        if (backPreview && backPreview.style) backPreview.style.display = 'none';
                        if (backPlaceholder && backPlaceholder.style) backPlaceholder.style.display = 'block';
                        if (backInput) backInput.value = '';
                        if (backLoading && backLoading.style) backLoading.style.display = 'none';
                        
                        // Hide extracted face container
                        const faceContainer = document.getElementById('extracted-face-container');
                        if (faceContainer) {
                            faceContainer.style.display = 'none';
                        }
                        
                        // Clear file references
                        frontImageFile = null;
                        backImageFile = null;
                        window.extractedFaceImage = null;
                        
                        // Hide debug panel
                        const debugPanel = document.getElementById('ocr-debug-panel');
                        if (debugPanel) {
                            debugPanel.classList.add('hidden');
                        }
                        
                        // Redirect to citizens list after 1.5 seconds
                        setTimeout(() => {
                            window.location.href = '/admin/users/citizens';
                        }, 1500);
                    }, 1000);
                } else {
                    console.error('Save failed:', data);
                    showToast(data.message || 'Failed to save data', 'error');
                }
            } catch (error) {
                console.error('Error saving data:', error);
                showToast('Error saving data: ' + (error.message || 'Please try again.'), 'error');
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }
}

// Wait for DOM to be ready - handles both cases: if DOM is already loaded or if we need to wait
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeIdReader);
} else {
    // DOM is already loaded, run immediately
    initializeIdReader();
}

// Toast notification function
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icon = type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️';
    toast.innerHTML = `
        <span>${icon}</span>
        <span style="flex: 1;">${message}</span>
    `;

    container.appendChild(toast);

    // Auto remove after 4 seconds
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 4000);
}

// Function to show error modal
function showErrorModal(title, errorMessage) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    errorDiv.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-red-600 dark:text-red-400">${title}</h3>
                    <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded p-4">
                        <pre class="text-sm text-red-800 dark:text-red-200 whitespace-pre-wrap font-mono">${errorMessage}</pre>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(errorDiv);
}

// Function to show billing error modal
function showBillingErrorModal(errorMessage, details) {
    const billingUrl = details.billing_url || 'https://console.cloud.google.com/billing/enable';
    const projectId = details.project_id || 'your-project';
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    errorDiv.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-yellow-600 dark:text-yellow-400">⚠️ Billing Required</h3>
                    <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded p-4">
                        <pre class="text-sm text-yellow-800 dark:text-yellow-200 whitespace-pre-wrap font-mono">${errorMessage}</pre>
                    </div>
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded p-4">
                        <h4 class="font-semibold mb-2 text-blue-900 dark:text-blue-100">💰 Free Tier Information:</h4>
                        <ul class="space-y-1 text-sm text-blue-800 dark:text-blue-200">
                            <li>✅ First 1,000 requests per month are <strong>FREE</strong></li>
                            <li>💵 After that: $1.50 per 1,000 requests</li>
                            <li>📊 Project ID: <code class="bg-blue-100 dark:bg-blue-900 px-1 rounded">${projectId}</code></li>
                        </ul>
                    </div>
                    <div class="flex space-x-2">
                        <a href="${billingUrl}" target="_blank" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 text-sm font-semibold">
                            🔗 Enable Billing Now
                        </a>
                        <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 text-sm">
                            Close
                        </button>
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-4">
                        <p>⏱️ After enabling billing, wait 2-3 minutes for it to activate, then try uploading your image again.</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(errorDiv);
}

// Function to show network error modal
function showNetworkErrorModal(errorMessage) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    errorDiv.innerHTML = `
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-3xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-red-600 dark:text-red-400">🌐 Network Connection Error</h3>
                    <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded p-4">
                        <pre class="text-sm text-red-800 dark:text-red-200 whitespace-pre-wrap font-mono">${errorMessage}</pre>
                    </div>
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded p-4">
                        <h4 class="font-semibold mb-2 text-blue-900 dark:text-blue-100">🔧 Troubleshooting Steps:</h4>
                        <ol class="space-y-2 text-sm text-blue-800 dark:text-blue-200 list-decimal list-inside">
                            <li>Check your internet connection - try opening a website in your browser</li>
                            <li>Test Google Cloud API access - try visiting <a href="https://vision.googleapis.com" target="_blank" class="underline">https://vision.googleapis.com</a> in your browser</li>
                            <li>If behind a firewall/proxy, ensure <code class="bg-blue-100 dark:bg-blue-900 px-1 rounded">*.googleapis.com</code> is allowed</li>
                            <li>Check DNS settings - try using Google DNS (8.8.8.8) or Cloudflare DNS (1.1.1.1)</li>
                            <li>If on a corporate network, contact your IT administrator to allow access to Google Cloud APIs</li>
                            <li>Try disabling VPN if you're using one</li>
                        </ol>
                    </div>
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded p-4">
                        <h4 class="font-semibold mb-2 text-yellow-900 dark:text-yellow-100">💡 Quick Test:</h4>
                        <p class="text-sm text-yellow-800 dark:text-yellow-200">
                            Open your browser and try to access: 
                            <a href="https://vision.googleapis.com" target="_blank" class="underline font-mono">https://vision.googleapis.com</a>
                            <br>If this doesn't load, you have a network connectivity issue.
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="https://vision.googleapis.com" target="_blank" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm font-semibold">
                            🔗 Test API Connection
                        </a>
                        <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(errorDiv);
}

