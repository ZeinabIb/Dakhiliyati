@extends('admin.layout')

@section('title', 'ID Reader')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Lebanese ID Reader</h1>
        <p class="text-gray-600 dark:text-gray-400">Upload images of the front and back of a Lebanese ID card to extract information automatically.</p>
    </div>

    <!-- Image Upload Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Front ID Upload -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Front of ID</h2>
            <div id="front-dropzone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center cursor-pointer hover:border-blue-500 transition-colors">
                <input type="file" id="front-input" accept="image/*" class="hidden">
                <div id="front-placeholder" class="space-y-4">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Click or drag image here</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">PNG, JPG up to 10MB</p>
                    </div>
                </div>
                <div id="front-preview" class="hidden">
                    <img id="front-image" src="" alt="Front ID" class="max-w-full h-auto rounded-lg mx-auto max-h-64">
                </div>
                <div id="front-loading" class="hidden mt-4">
                    <div class="flex items-center justify-center space-x-2">
                        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Processing with Google Cloud Vision...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back ID Upload -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Back of ID</h2>
            <div id="back-dropzone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center cursor-pointer hover:border-blue-500 transition-colors">
                <input type="file" id="back-input" accept="image/*" class="hidden">
                <div id="back-placeholder" class="space-y-4">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Click or drag image here</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">PNG, JPG up to 10MB</p>
                    </div>
                </div>
                <div id="back-preview" class="hidden">
                    <img id="back-image" src="" alt="Back ID" class="max-w-full h-auto rounded-lg mx-auto max-h-64">
                </div>
                <div id="back-loading" class="hidden mt-4">
                    <div class="flex items-center justify-center space-x-2">
                        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Processing with Google Cloud Vision...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Extracted Data Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Extracted Information</h2>
            <button id="clear-all" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                Clear All
            </button>
        </div>

        <form id="id-data-form" class="space-y-6">
            <!-- Front Side Fields -->
            <div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Front Side Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name (الاسم)</label>
                        <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="surname" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Surname (الشهرة)</label>
                        <input type="text" id="surname" name="surname" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="father_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Father's Name (اسم الأب)</label>
                        <input type="text" id="father_name" name="father_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="mother_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mother's Name (اسم الأم)</label>
                        <input type="text" id="mother_name" name="mother_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="place_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Place of Birth (محل الولادة)</label>
                        <input type="text" id="place_of_birth" name="place_of_birth" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Birth (تاريخ الولادة)</label>
                        <input type="text" id="date_of_birth" name="date_of_birth" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="id_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ID Number (رقم الهوية)</label>
                        <input type="text" id="id_number" name="id_number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Back Side Fields -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Back Side Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender (الجنس)</label>
                        <input type="text" id="gender" name="gender" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="marital_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Marital Status (الوضع العائلي)</label>
                        <input type="text" id="marital_status" name="marital_status" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="husband_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Husband's Name (اسم الزوج)</label>
                        <input type="text" id="husband_name" name="husband_name" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="registration_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Registration Number (رقم السجل)</label>
                        <input type="text" id="registration_number" name="registration_number" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="neighborhood" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Neighborhood/Village (المحلة أو القرية)</label>
                        <input type="text" id="neighborhood" name="neighborhood" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="governorate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Governorate (المحافظة)</label>
                        <input type="text" id="governorate" name="governorate" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="district" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">District (القضاء)</label>
                        <input type="text" id="district" name="district" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="date_of_issue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Issue (تاريخ الإصدار)</label>
                        <input type="text" id="date_of_issue" name="date_of_issue" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="blood_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Blood Type (فئة الدم)</label>
                        <input type="text" id="blood_type" name="blood_type" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    Save ID Data
                </button>
            </div>
        </form>
    </div>

    <!-- Debug Panel (Optional - can be hidden in production) -->
    <div id="ocr-debug-panel" class="bg-gray-100 dark:bg-gray-800 rounded-lg p-4 text-sm hidden">
        <h3 class="font-semibold mb-2 text-gray-900 dark:text-white">OCR Extracted Text (Debug)</h3>
        <div id="ocr-debug-content" class="space-y-2"></div>
    </div>

    <!-- Configuration Status -->
    <div id="config-status" class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mt-6">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <div class="flex-1">
                <p class="text-sm font-semibold text-yellow-800 dark:text-yellow-200 mb-2">Google Cloud Vision API Setup Required</p>
                <p class="text-sm text-yellow-700 dark:text-yellow-300 mb-3">
                    To use the ID Reader, you need to configure Google Cloud Vision API credentials.
                </p>
                <div class="space-y-2 text-xs text-yellow-700 dark:text-yellow-300">
                    <p><strong>Quick Setup:</strong></p>
                    <ol class="list-decimal list-inside space-y-1 ml-2">
                        <li>Open your <code class="bg-yellow-100 dark:bg-yellow-900 px-1 rounded">.env</code> file</li>
                        <li>Add: <code class="bg-yellow-100 dark:bg-yellow-900 px-1 rounded">GOOGLE_APPLICATION_CREDENTIALS=storage/app/google-credentials.json</code></li>
                        <li>Get credentials from <a href="https://console.cloud.google.com/" target="_blank" class="underline">Google Cloud Console</a></li>
                        <li>Place the JSON file in <code class="bg-yellow-100 dark:bg-yellow-900 px-1 rounded">storage/app/</code></li>
                        <li>Run: <code class="bg-yellow-100 dark:bg-yellow-900 px-1 rounded">php artisan config:clear</code></li>
                    </ol>
                    <p class="mt-2">
                        <a href="{{ route('admin.id-reader.setup') }}" class="inline-block px-3 py-1 bg-yellow-600 text-white rounded text-sm hover:bg-yellow-700 mr-2">📋 Setup Instructions</a>
                        <a href="{{ route('admin.id-reader.check-config') }}" target="_blank" class="inline-block px-3 py-1 bg-blue-600 text-white rounded text-sm hover:bg-blue-700 mr-2">🔍 Check Status</a>
                        <a href="{{ route('admin.id-reader.diagnose') }}" target="_blank" class="inline-block px-3 py-1 bg-gray-600 text-white rounded text-sm hover:bg-gray-700">🔧 Diagnose</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mt-6">
        <p class="text-sm text-blue-800 dark:text-blue-200">
            <strong>Tip:</strong> For best OCR results, ensure images are clear, well-lit, and the text is readable. Google Cloud Vision API provides high accuracy for Arabic text recognition.
        </p>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/id-reader.js'])
@endpush
@endsection

