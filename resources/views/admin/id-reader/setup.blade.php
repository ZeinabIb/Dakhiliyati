@extends('admin.layout')

@section('title', 'Setup Google Cloud Vision API')

@section('content')
<div class="px-4 py-6 sm:px-0 max-w-4xl mx-auto">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Setup Google Cloud Vision API</h1>
        
        <div class="space-y-6">
            <!-- Step 1 -->
            <div class="border-l-4 border-blue-500 pl-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Step 1: Open your .env file</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-2">Location:</p>
                <code class="block bg-gray-100 dark:bg-gray-700 p-2 rounded text-sm">{{ $envPath }}</code>
            </div>
            
            <!-- Step 2 -->
            <div class="border-l-4 border-blue-500 pl-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Step 2: Add this line to your .env file</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-2">Copy and paste this at the end of your .env file:</p>
                <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded">
                    <code class="text-sm text-gray-900 dark:text-white break-all">{{ $exampleLine }}</code>
                    <button onclick="copyToClipboard('{{ $exampleLine }}')" class="mt-2 px-3 py-1 bg-blue-500 text-white rounded text-sm hover:bg-blue-600">
                        Copy to Clipboard
                    </button>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="border-l-4 border-blue-500 pl-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Step 3: Get Google Cloud Credentials</h2>
                <ol class="list-decimal list-inside space-y-2 text-gray-600 dark:text-gray-400">
                    <li>Go to <a href="https://console.cloud.google.com/" target="_blank" class="text-blue-500 underline">Google Cloud Console</a></li>
                    <li>Create or select a project</li>
                    <li>Enable "Cloud Vision API" (APIs & Services > Library > search "Cloud Vision API")</li>
                    <li>Create a Service Account:
                        <ul class="list-disc list-inside ml-4 mt-1">
                            <li>APIs & Services > Credentials > Create Credentials > Service Account</li>
                            <li>Name: <code class="bg-gray-200 dark:bg-gray-600 px-1 rounded">id-reader</code></li>
                            <li>Role: <code class="bg-gray-200 dark:bg-gray-600 px-1 rounded">Cloud Vision API User</code></li>
                        </ul>
                    </li>
                    <li>Download JSON key:
                        <ul class="list-disc list-inside ml-4 mt-1">
                            <li>Click on the service account > Keys tab</li>
                            <li>Add Key > Create new key > JSON</li>
                            <li>Download the file</li>
                        </ul>
                    </li>
                    <li>Save the file as <code class="bg-gray-200 dark:bg-gray-600 px-1 rounded">google-credentials.json</code> in <code class="bg-gray-200 dark:bg-gray-600 px-1 rounded">storage/app/</code></li>
                </ol>
            </div>
            
            <!-- Step 4 -->
            <div class="border-l-4 border-blue-500 pl-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Step 4: Clear config cache</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-2">Run this command in your terminal:</p>
                <code class="block bg-gray-100 dark:bg-gray-700 p-2 rounded text-sm">php artisan config:clear</code>
            </div>
            
            <!-- Step 5 -->
            <div class="border-l-4 border-green-500 pl-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Step 5: Verify Setup</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-4">Check your configuration:</p>
                <a href="{{ route('admin.id-reader.check-config') }}" target="_blank" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Check Configuration Status
                </a>
            </div>
        </div>
        
        <div class="mt-8 p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                <strong>Note:</strong> Google Cloud Vision API offers 1,000 free requests per month. After that, it's $1.50 per 1,000 requests.
            </p>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied to clipboard!');
    });
}
</script>
@endsection

