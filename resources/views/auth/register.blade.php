@extends('auth.layout')

@section('title', 'Register')
@section('header-title', 'Create Account')
@section('header-subtitle', 'Register with face recognition for secure access')

@section('content')
<form id="registerForm">
    @csrf
    
    <div class="form-row">
        <div class="form-group">
            <label for="id_number">ID Number *</label>
            <input type="text" id="id_number" name="id_number" required>
            <div class="error-message" id="id_number_error"></div>
        </div>
        <div class="form-group">
            <label for="username">Username *</label>
            <input type="text" id="username" name="username" required>
            <div class="error-message" id="username_error"></div>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
            <div class="error-message" id="email_error"></div>
        </div>
        <div class="form-group">
            <label for="password">Password *</label>
            <input type="password" id="password" name="password" required minlength="8">
            <div class="error-message" id="password_error"></div>
        </div>
    </div>

    <div class="form-group">
        <label for="password_confirmation">Confirm Password *</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>
    </div>

    <div class="form-group">
        <label>Face Recognition *</label>
        <div class="camera-container">
            <div class="camera-placeholder" id="cameraPlaceholder">
                <div class="camera-placeholder-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div style="text-align: center;">
                    <div style="font-weight: 600; margin-bottom: 0.25rem;">Camera Ready</div>
                    <div style="font-size: 0.875rem; opacity: 0.8;">Click "Start Camera" to begin face capture</div>
                </div>
            </div>
            <video id="video" autoplay playsinline style="display: none;"></video>
            <canvas id="canvas"></canvas>
            <div class="camera-controls">
                <button type="button" class="btn btn-secondary" id="startCamera">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    Start Camera
                </button>
                <button type="button" class="btn btn-primary" id="captureFace" disabled>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Capture Face
                </button>
                <button type="button" class="btn btn-secondary" id="retakeFace" style="display: none;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Retake
                </button>
            </div>
            <img id="capturedPreview" class="captured-preview" alt="Captured face">
        </div>
        <div class="error-message" id="face_error"></div>
        <div class="security-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            Your face data is encrypted and secure
        </div>
    </div>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p style="margin-top: 1rem; color: #64748b; font-weight: 500;">Processing your registration...</p>
    </div>

    <div class="submit-btn-wrapper">
        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            Create Account
        </button>
    </div>

    <div class="auth-footer">
        <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </div>
</form>

@push('scripts')
<script>
let stream = null;
let capturedFaceImage = null;

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Check if getUserMedia is supported
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        showError('face_error', 'Your browser does not support camera access. Please use a modern browser like Chrome, Firefox, or Edge.');
        document.getElementById('startCamera').disabled = true;
        return;
    }

    // Start camera
    document.getElementById('startCamera').addEventListener('click', async () => {
        try {
            const video = document.getElementById('video');
            
            // Request camera access
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { 
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                } 
            });
            
            // Set video source
            video.srcObject = stream;
            video.style.display = 'block';
            document.getElementById('cameraPlaceholder').style.display = 'none';
            
            // Wait for video to be ready
            video.onloadedmetadata = () => {
                video.play().catch(err => {
                    console.error('Error playing video:', err);
                    showError('face_error', 'Could not start video stream.');
                });
            };
            
            // Enable capture button after video starts playing
            video.onplaying = () => {
                document.getElementById('captureFace').disabled = false;
                document.getElementById('startCamera').disabled = true;
                clearError('face_error');
            };
            
        } catch (error) {
            console.error('Camera error:', error);
            let errorMessage = 'Could not access camera. ';
            
            if (error.name === 'NotAllowedError' || error.name === 'PermissionDeniedError') {
                errorMessage += 'Please allow camera permissions in your browser settings.';
            } else if (error.name === 'NotFoundError' || error.name === 'DevicesNotFoundError') {
                errorMessage += 'No camera found. Please connect a camera.';
            } else if (error.name === 'NotReadableError' || error.name === 'TrackStartError') {
                errorMessage += 'Camera is already in use by another application.';
            } else {
                errorMessage += 'Please ensure camera permissions are granted and try again.';
            }
            
            showError('face_error', errorMessage);
        }
    });

    // Capture face
    document.getElementById('captureFace').addEventListener('click', () => {
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        
        if (!video.videoWidth || !video.videoHeight) {
            showError('face_error', 'Video is not ready. Please wait a moment and try again.');
            return;
        }
        
        const context = canvas.getContext('2d');
        
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0);
        
        // Convert to base64
        capturedFaceImage = canvas.toDataURL('image/jpeg', 0.8);
        
        if (!capturedFaceImage || capturedFaceImage.length < 100) {
            showError('face_error', 'Failed to capture image. Please try again.');
            return;
        }
        
        console.log('Face captured successfully. Image size:', capturedFaceImage.length, 'bytes');
        
        // Show preview
        document.getElementById('capturedPreview').src = capturedFaceImage;
        document.getElementById('capturedPreview').classList.add('show');
        document.getElementById('retakeFace').style.display = 'inline-flex';
        document.getElementById('captureFace').style.display = 'none';
        
        // Stop camera
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }
        
        // Enable submit
        document.getElementById('submitBtn').disabled = false;
        clearError('face_error');
    });

    // Retake face
    document.getElementById('retakeFace').addEventListener('click', () => {
        capturedFaceImage = null;
        document.getElementById('capturedPreview').classList.remove('show');
        document.getElementById('retakeFace').style.display = 'none';
        document.getElementById('captureFace').style.display = 'inline-flex';
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('startCamera').disabled = false;
        
        // Hide video and show placeholder
        const video = document.getElementById('video');
        video.style.display = 'none';
        video.srcObject = null;
        document.getElementById('cameraPlaceholder').style.display = 'flex';
        
        // Start camera again
        document.getElementById('startCamera').click();
    });

    // Form submission
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        if (!capturedFaceImage) {
            showError('face_error', 'Please capture your face first.');
            return;
        }
        
        console.log('Submitting registration form...');
        console.log('Face image length:', capturedFaceImage.length);
        
        const formData = {
            id_number: document.getElementById('id_number').value,
            username: document.getElementById('username').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('password_confirmation').value,
            face_image: capturedFaceImage,
            _token: document.querySelector('input[name="_token"]').value
        };
        
        // Clear previous errors
        clearAllErrors();
        
        // Show loading
        document.getElementById('loading').classList.add('show');
        document.getElementById('submitBtn').disabled = true;
        
        try {
            console.log('Sending request to:', '{{ route("auth.register.store") }}');
            const response = await fetch('{{ route("auth.register.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            console.log('Response status:', response.status);
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                // Success - redirect to dashboard
                window.location.href = '{{ route("frontend.dashboard") }}';
            } else {
                // Show errors
                if (data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        showError(field + '_error', data.errors[field][0]);
                    });
                } else {
                    showError('face_error', data.message || 'Registration failed. Please try again.');
                }
                document.getElementById('loading').classList.remove('show');
                document.getElementById('submitBtn').disabled = false;
            }
        } catch (error) {
            console.error('Registration error:', error);
            showError('face_error', 'An error occurred. Please try again.');
            document.getElementById('loading').classList.remove('show');
            document.getElementById('submitBtn').disabled = false;
        }
    });
});

function showError(fieldId, message) {
    const errorElement = document.getElementById(fieldId);
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.classList.add('show');
    }
}

function clearError(fieldId) {
    const errorElement = document.getElementById(fieldId);
    if (errorElement) {
        errorElement.textContent = '';
        errorElement.classList.remove('show');
    }
}

function clearAllErrors() {
    document.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
        el.classList.remove('show');
    });
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
});
</script>
@endpush
@endsection

