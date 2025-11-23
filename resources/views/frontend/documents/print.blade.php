<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Print Document - {{ $documentRequest->process_code }}</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            @page {
                margin: 0.5cm;
                size: A4;
            }
        }
        
        body {
            font-family: 'Arial', 'Tahoma', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .print-container {
            background: white;
            max-width: 210mm;
            margin: 0 auto;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        /* Ensure document header is properly aligned */
        .criminal-record-document .document-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }
        
        .criminal-record-document .header-logo {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .criminal-record-document .header-text {
            flex: 1;
            text-align: right;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .criminal-record-document .logo-image {
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }
        
        /* Ensure proper spacing and alignment */
        .criminal-record-document {
            display: flex;
            flex-direction: column;
        }
        
        .print-actions {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-print {
            background: #6366f1;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 10px;
            transition: background 0.3s;
        }
        
        .btn-print:hover {
            background: #4f46e5;
        }
        
        .btn-back {
            background: #6b7280;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
            transition: background 0.3s;
        }
        
        .btn-back:hover {
            background: #4b5563;
        }
        
        {!! $css !!}
        
        /* Ultra-compact spacing to fit everything on one page */
        .criminal-record-document {
            width: 100% !important;
            max-width: 100% !important;
            padding: 8mm 12mm !important;
            min-height: auto !important;
            box-sizing: border-box !important;
            font-size: 12px !important;
        }
        
        .criminal-record-document .document-header {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 15px !important;
            margin-bottom: 8px !important;
            padding-bottom: 5px !important;
            border-bottom: 2px solid #1e40af !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }
        
        .criminal-record-document .header-logo {
            flex-shrink: 0 !important;
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            margin: 0 !important;
            padding: 0 !important;
            width: auto !important;
            min-width: 120px !important;
        }
        
        .criminal-record-document .header-text {
            flex: 1 !important;
            text-align: right !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
            align-items: flex-end !important;
            margin: 0 !important;
            padding: 0 !important;
            width: auto !important;
        }
        
        .criminal-record-document .header-text .org-name {
            margin-bottom: 1px !important;
            font-size: 13px !important;
            line-height: 1.2 !important;
        }
        
        .criminal-record-document .header-text .org-sub {
            margin-bottom: 0px !important;
            font-size: 11px !important;
            line-height: 1.2 !important;
        }
        
        .criminal-record-document .logo-image {
            max-width: 120px !important;
            width: auto !important;
            height: auto !important;
            max-height: 140px !important;
            object-fit: contain !important;
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        /* Ensure header content aligns with document margins */
        .criminal-record-document > * {
            width: 100% !important;
            box-sizing: border-box !important;
        }
        
        /* Align document title and other sections with header */
        .criminal-record-document .document-title,
        .criminal-record-document .reference-number,
        .criminal-record-document .personal-info-section,
        .criminal-record-document .criminal-records-section {
            width: 100% !important;
            box-sizing: border-box !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        /* Ensure reference number aligns properly */
        .criminal-record-document .reference-number {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            direction: ltr !important;
            margin: 4px 0 !important;
        }
        
        /* Ensure tables use full width */
        .criminal-record-document .info-table,
        .criminal-record-document .records-table {
            width: 100% !important;
            box-sizing: border-box !important;
        }
        
        /* Ultra-compact spacing in document title */
        .criminal-record-document .document-title {
            margin: 6px 0 4px 0 !important;
        }
        
        .criminal-record-document .title-main {
            margin-bottom: 2px !important;
            font-size: 18px !important;
            line-height: 1.2 !important;
        }
        
        .criminal-record-document .title-sub {
            font-size: 13px !important;
            line-height: 1.2 !important;
        }
        
        /* Ultra-compact spacing in personal info section */
        .criminal-record-document .personal-info-section {
            margin: 6px 0 !important;
        }
        
        /* Ultra-compact layout for tables - 2 fields per row */
        .criminal-record-document .personal-info-section {
            display: block !important;
        }
        
        /* Convert table to grid layout for 2 columns */
        .criminal-record-document .info-table {
            margin-bottom: 4px !important;
            width: 100% !important;
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 4px !important;
            border: none !important;
        }
        
        /* Each row becomes a grid item */
        .criminal-record-document .info-table tr {
            display: grid !important;
            grid-template-columns: 35% 65% !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 3px !important;
            background: #fafafa !important;
        }
        
        .criminal-record-document .info-table td {
            display: block !important;
            padding: 3px 6px !important;
            font-size: 11px !important;
            line-height: 1.3 !important;
            box-sizing: border-box !important;
        }
        
        .criminal-record-document .info-table .label-cell {
            font-size: 11px !important;
            padding: 3px 6px !important;
            font-weight: 600 !important;
            text-align: right !important;
            color: #475569 !important;
            border-right: 1px solid #e2e8f0 !important;
            border-bottom: none !important;
        }
        
        .criminal-record-document .info-table .value-cell {
            font-size: 11px !important;
            padding: 3px 6px !important;
            font-weight: bold !important;
            text-align: right !important;
            color: #1a202c !important;
            border-bottom: none !important;
        }
        
        /* Ultra-compact spacing in request info */
        .criminal-record-document .request-info {
            margin: 4px 0 !important;
            padding: 4px !important;
            font-size: 11px !important;
        }
        
        .criminal-record-document .officer-signature {
            margin-top: 6px !important;
            font-size: 11px !important;
        }
        
        .criminal-record-document .signature-line {
            width: 150px !important;
            margin-top: 3px !important;
        }
        
        /* Ultra-compact spacing in criminal records section */
        .criminal-record-document .criminal-records-section {
            margin: 8px 0 !important;
        }
        
        .criminal-record-document .section-title {
            margin-bottom: 6px !important;
            padding: 5px !important;
            font-size: 12px !important;
            line-height: 1.3 !important;
        }
        
        .criminal-record-document .records-table {
            margin: 6px 0 !important;
            font-size: 11px !important;
        }
        
        .criminal-record-document .records-table th {
            padding: 6px 8px !important;
            font-size: 11px !important;
        }
        
        .criminal-record-document .records-table td {
            padding: 8px !important;
            font-size: 11px !important;
        }
        
        .criminal-record-document .no-record {
            height: 100px !important;
        }
        
        .criminal-record-document .no-record-text {
            font-size: 18px !important;
        }
        
        .criminal-record-document .issue-info {
            margin-top: 6px !important;
            font-size: 11px !important;
        }
        
        /* Ultra-compact footer spacing */
        .criminal-record-document .document-footer {
            margin-top: 10px !important;
        }
        
        .criminal-record-document .stamps-area {
            margin-bottom: 8px !important;
        }
        
        .criminal-record-document .stamp-circle {
            width: 60px !important;
            height: 60px !important;
        }
        
        .criminal-record-document .stamp-text {
            font-size: 8px !important;
        }
        
        .criminal-record-document .signature-block {
            margin: 8px 0 !important;
        }
        
        .criminal-record-document .signature-name {
            font-size: 13px !important;
            margin-bottom: 2px !important;
        }
        
        .criminal-record-document .signature-title {
            font-size: 11px !important;
            margin-bottom: 4px !important;
        }
        
        .criminal-record-document .signature-line-long {
            width: 250px !important;
        }
        
        .criminal-record-document .document-meta {
            margin-top: 8px !important;
            font-size: 10px !important;
        }
        
        @media print {
            .criminal-record-document {
                width: 210mm !important;
                padding: 6mm 10mm !important;
                min-height: auto !important;
                font-size: 11px !important;
            }
            
            .criminal-record-document .document-header {
                margin-bottom: 6px !important;
                padding-bottom: 4px !important;
            }
            
            .criminal-record-document .logo-image {
                max-width: 100px !important;
                max-height: 120px !important;
            }
            
            .criminal-record-document .document-title {
                margin: 5px 0 !important;
            }
            
            .criminal-record-document .personal-info-section {
                margin: 5px 0 !important;
            }
            
            .criminal-record-document .criminal-records-section {
                margin: 6px 0 !important;
            }
            
            .criminal-record-document .info-table td {
                padding: 3px 6px !important;
            }
            
            .criminal-record-document .records-table td {
                padding: 6px !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print print-actions">
        <button onclick="window.print()" class="btn-print">
            🖨️ Print Document
        </button>
        <a href="{{ route('frontend.documents.show', $documentRequest) }}" class="btn-back">
            ← Back to Document
        </a>
    </div>
    
    <div class="print-container">
        {!! $html !!}
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        // Function to capture document as image and save
        function captureAndSaveDocument() {
            return new Promise(function(resolve, reject) {
            const printContainer = document.querySelector('.print-container');
            
            if (!printContainer) {
                alert('Document container not found');
                return;
            }

            // Show loading indicator
            const loadingMsg = document.createElement('div');
            loadingMsg.style.cssText = 'position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.8); color: white; padding: 20px; border-radius: 8px; z-index: 10000;';
            loadingMsg.textContent = 'Capturing document...';
            document.body.appendChild(loadingMsg);

            // Use html2canvas to capture the document
            html2canvas(printContainer, {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff',
                width: printContainer.scrollWidth,
                height: printContainer.scrollHeight,
            }).then(function(canvas) {
                // Convert canvas to base64 PNG
                const imageData = canvas.toDataURL('image/png');
                
                // Determine the correct route (frontend or admin)
                const saveRoute = @if(auth()->check() && auth()->user()->hasPosition('secretary'))
                    '{{ route("admin.workflow.secretary.save-printed", $documentRequest) }}'
                @else
                    '{{ route("frontend.documents.save-printed", $documentRequest) }}'
                @endif;
                
                // Send to server
                fetch(saveRoute, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        image_data: imageData
                    })
                })
                .then(response => response.json())
                .then(data => {
                    document.body.removeChild(loadingMsg);
                    if (data.success) {
                        if (!@json(isset($autoSave) && $autoSave)) {
                            alert('Document saved successfully!');
                        }
                        resolve(data);
                    } else {
                        const errorMsg = 'Error: ' + (data.message || 'Failed to save document');
                        if (!@json(isset($autoSave) && $autoSave)) {
                            alert(errorMsg);
                        }
                        reject(new Error(errorMsg));
                    }
                })
                .catch(error => {
                    document.body.removeChild(loadingMsg);
                    console.error('Error:', error);
                    const errorMsg = 'Failed to save document. Please try again.';
                    if (!@json(isset($autoSave) && $autoSave)) {
                        alert(errorMsg);
                    }
                    reject(error);
                });
            })
            .catch(error => {
                document.body.removeChild(loadingMsg);
                console.error('Error capturing document:', error);
                const errorMsg = 'Failed to capture document. Please try again.';
                if (!@json(isset($autoSave) && $autoSave)) {
                    alert(errorMsg);
                }
                reject(error);
            });
            });
        }

        // Auto-capture when print button is clicked
        document.addEventListener('DOMContentLoaded', function() {
            const printButton = document.querySelector('.btn-print');
            if (printButton) {
                printButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Capture and save first, then print
                    captureAndSaveDocument();
                    // Small delay to ensure save completes, then print
                    setTimeout(function() {
                        window.print();
                    }, 1000);
                });
            }

            // Auto-capture and save if autoSave is enabled (for secretary finalization)
            @if(isset($autoSave) && $autoSave)
            setTimeout(function() {
                captureAndSaveDocument().then(function() {
                    // After saving, show success message and redirect
                    alert('Document image saved successfully!');
                    window.location.href = '{{ route("admin.workflow.secretary.index") }}';
                }).catch(function(error) {
                    console.error('Error saving document:', error);
                    alert('Document saved, but image capture failed. You can view and save it manually.');
                    window.location.href = '{{ route("admin.workflow.secretary.index") }}';
                });
            }, 2000); // Wait 2 seconds for page to fully render
            @endif
        });
    </script>
</body>
</html>

