@extends('admin.layout')

@section('title', 'ID Reader')
@section('subtitle', 'Extract data from Lebanese ID cards')

@section('content')
<!-- Image Upload Section -->
<div class="grid grid-2" style="margin-bottom: 2rem;">
    <!-- Front ID Upload -->
    <div class="card">
        <div class="card-title">Front of ID</div>
        <div id="front-dropzone" class="upload-zone">
            <input type="file" id="front-input" accept="image/*" style="display: none;">
            <div id="front-placeholder">
                <svg style="width: 56px; height: 56px; margin: 0 auto 1rem; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p style="color: #1a202c; font-weight: 600; margin-bottom: 0.5rem; font-size: 1rem;">Click or drag image here</p>
                <p style="color: #64748b; font-size: 0.875rem;">PNG, JPG up to 10MB</p>
            </div>
            <div id="front-preview" style="display: none;">
                <img id="front-image" src="" alt="Front ID" style="max-width: 100%; height: auto; border-radius: 12px; margin: 0 auto; max-height: 300px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            </div>
            <div id="front-loading" style="display: none; margin-top: 1rem;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 0.75rem;">
                    <div style="width: 24px; height: 24px; border: 3px solid #e2e8f0; border-top-color: #6366f1; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                    <p style="color: #64748b; font-size: 0.875rem; font-weight: 500;">Processing with Google Cloud Vision...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Back ID Upload -->
    <div class="card">
        <div class="card-title">Back of ID</div>
        <div id="back-dropzone" class="upload-zone">
            <input type="file" id="back-input" accept="image/*" style="display: none;">
            <div id="back-placeholder">
                <svg style="width: 56px; height: 56px; margin: 0 auto 1rem; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <p style="color: #1a202c; font-weight: 600; margin-bottom: 0.5rem; font-size: 1rem;">Click or drag image here</p>
                <p style="color: #64748b; font-size: 0.875rem;">PNG, JPG up to 10MB</p>
            </div>
            <div id="back-preview" style="display: none;">
                <img id="back-image" src="" alt="Back ID" style="max-width: 100%; height: auto; border-radius: 12px; margin: 0 auto; max-height: 300px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
            </div>
            <div id="back-loading" style="display: none; margin-top: 1rem;">
                <div style="display: flex; align-items: center; justify-content: center; gap: 0.75rem;">
                    <div style="width: 24px; height: 24px; border: 3px solid #e2e8f0; border-top-color: #6366f1; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                    <p style="color: #64748b; font-size: 0.875rem; font-weight: 500;">Processing with Google Cloud Vision...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extracted Data Form -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0;">
        <div class="card-title" style="margin: 0;">Extracted Information</div>
        <button id="clear-all" class="btn btn-danger" style="font-size: 0.875rem;">Clear All</button>
    </div>

    <form id="id-data-form">
        <!-- Front Side Fields -->
        <div style="margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                <span style="width: 4px; height: 24px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 2px;"></span>
                Front Side Information
            </h3>
            <div class="grid grid-2">
                <div>
                    <label for="name">Name (الاسم)</label>
                    <input type="text" id="name" name="name">
                </div>
                <div>
                    <label for="surname">Surname (الشهرة)</label>
                    <input type="text" id="surname" name="surname">
                </div>
                <div>
                    <label for="father_name">Father's Name (اسم الأب)</label>
                    <input type="text" id="father_name" name="father_name">
                </div>
                <div>
                    <label for="mother_name">Mother's Name (اسم الأم)</label>
                    <input type="text" id="mother_name" name="mother_name">
                </div>
                <div>
                    <label for="place_of_birth">Place of Birth (محل الولادة)</label>
                    <input type="text" id="place_of_birth" name="place_of_birth">
                </div>
                <div>
                    <label for="date_of_birth">Date of Birth (تاريخ الولادة)</label>
                    <input type="text" id="date_of_birth" name="date_of_birth" placeholder="YYYY-MM-DD">
                </div>
                <div>
                    <label for="id_number">ID Number (رقم الهوية)</label>
                    <input type="text" id="id_number" name="id_number">
                </div>
            </div>
        </div>

        <!-- Back Side Fields -->
        <div style="margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #1a202c; margin-bottom: 1.5rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 0.75rem;">
                <span style="width: 4px; height: 24px; background: linear-gradient(135deg, #10b981, #34d399); border-radius: 2px;"></span>
                Back Side Information
            </h3>
            <div class="grid grid-2">
                <div>
                    <label for="gender">Gender (الجنس)</label>
                    <input type="text" id="gender" name="gender">
                </div>
                <div>
                    <label for="marital_status">Marital Status (الوضع العائلي)</label>
                    <input type="text" id="marital_status" name="marital_status">
                </div>
                <div>
                    <label for="husband_name">Husband's Name (اسم الزوج)</label>
                    <input type="text" id="husband_name" name="husband_name">
                </div>
                <div>
                    <label for="registration_number">Registration Number (رقم السجل)</label>
                    <input type="text" id="registration_number" name="registration_number">
                </div>
                <div>
                    <label for="neighborhood">Neighborhood (المحلة أو القرية)</label>
                    <input type="text" id="neighborhood" name="neighborhood">
                </div>
                <div>
                    <label for="governorate">Governorate (المحافظة)</label>
                    <input type="text" id="governorate" name="governorate">
                </div>
                <div>
                    <label for="district">District (القضاء)</label>
                    <input type="text" id="district" name="district">
                </div>
                <div>
                    <label for="date_of_issue">Date of Issue (تاريخ الإصدار)</label>
                    <input type="text" id="date_of_issue" name="date_of_issue" placeholder="YYYY-MM-DD">
                </div>
                <div>
                    <label for="blood_type">Blood Type (فئة الدم)</label>
                    <input type="text" id="blood_type" name="blood_type">
                </div>
            </div>
        </div>
        
        <!-- Submit Button -->
        <div style="display: flex; justify-content: flex-end; padding-top: 1.5rem; border-top: 2px solid #e2e8f0; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary" style="min-width: 180px; justify-content: center; padding: 1rem 2rem; font-size: 1rem;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save ID Data
            </button>
        </div>
    </form>
</div>

<!-- Debug Panel -->
<div id="ocr-debug-panel" class="card" style="display: none; margin-top: 1.5rem;">
    <div class="card-title" style="display: flex; align-items: center; justify-content: space-between;">
        <span style="display: flex; align-items: center; gap: 0.5rem;">
            <svg style="width: 20px; height: 20px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
            </svg>
            OCR Extracted Text (Debug)
        </span>
        <button onclick="document.getElementById('ocr-debug-panel').style.display='none'" style="background: none; border: none; color: #64748b; cursor: pointer; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.875rem;">Hide</button>
    </div>
    <div id="ocr-debug-content" style="font-family: monospace; font-size: 0.75rem; color: #64748b; white-space: pre-wrap; max-height: 500px; overflow-y: auto; background: #f8fafc; padding: 1rem; border-radius: 10px; border: 1px solid #e2e8f0;"></div>
</div>

<style>
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

@endsection

@push('scripts')
<script src="{{ asset('js/id-reader.js') }}" defer></script>
@endpush
