"""
Flask API Example for Face Verification
This is a simple example Flask API that handles face verification requests.
You should replace this with your actual DeepSeek AI implementation.
"""

from flask import Flask, request, jsonify
from flask_cors import CORS
import base64
import cv2
import numpy as np
from PIL import Image
import io

app = Flask(__name__)
CORS(app)  # Enable CORS for Laravel requests

# TODO: Import your DeepSeek AI face recognition library here
# from your_face_recognition_module import compare_faces, detect_face


def base64_to_image(base64_string):
    """Convert base64 string to OpenCV image"""
    try:
        # Remove data:image prefix if present
        if ',' in base64_string:
            base64_string = base64_string.split(',')[1]
        
        image_data = base64.b64decode(base64_string)
        image = Image.open(io.BytesIO(image_data))
        return cv2.cvtColor(np.array(image), cv2.COLOR_RGB2BGR)
    except Exception as e:
        print(f"Error converting base64 to image: {e}")
        return None


def detect_face_in_image(image):
    """
    Detect if an image contains a face.
    TODO: Replace with your actual face detection implementation (DeepSeek AI)
    """
    # Example using OpenCV's Haar Cascade (replace with DeepSeek AI)
    gray = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)
    face_cascade = cv2.CascadeClassifier(cv2.data.haarcascades + 'haarcascade_frontalface_default.xml')
    faces = face_cascade.detectMultiScale(gray, 1.1, 4)
    return len(faces) > 0


def compare_faces(image1, image2):
    """
    Compare two face images and return similarity score.
    TODO: Replace with your actual DeepSeek AI face comparison implementation
    """
    # Example placeholder - replace with DeepSeek AI
    # This is just a dummy implementation
    try:
        # Convert to grayscale for comparison
        gray1 = cv2.cvtColor(image1, cv2.COLOR_BGR2GRAY)
        gray2 = cv2.cvtColor(image2, cv2.COLOR_BGR2GRAY)
        
        # Resize to same size
        gray1 = cv2.resize(gray1, (100, 100))
        gray2 = cv2.resize(gray2, (100, 100))
        
        # Calculate similarity (simple histogram comparison)
        hist1 = cv2.calcHist([gray1], [0], None, [256], [0, 256])
        hist2 = cv2.calcHist([gray2], [0], None, [256], [0, 256])
        
        # Compare histograms
        correlation = cv2.compareHist(hist1, hist2, cv2.HISTCMP_CORREL)
        
        return correlation
    except Exception as e:
        print(f"Error comparing faces: {e}")
        return 0.0


@app.route('/api/verify-face', methods=['POST'])
def verify_face():
    """
    Verify if uploaded photo matches profile photo.
    
    Expected JSON:
    {
        "profile_photo": "base64_string",
        "uploaded_photo": "base64_string"
    }
    
    Returns JSON:
    {
        "verified": true/false,
        "confidence": 0.0-1.0,
        "has_face": true/false,
        "message": "Optional message"
    }
    """
    try:
        data = request.get_json()
        
        if not data:
            return jsonify({
                'verified': False,
                'confidence': 0.0,
                'has_face': False,
                'message': 'No data provided'
            }), 400
        
        profile_photo_b64 = data.get('profile_photo')
        uploaded_photo_b64 = data.get('uploaded_photo')
        
        if not profile_photo_b64 or not uploaded_photo_b64:
            return jsonify({
                'verified': False,
                'confidence': 0.0,
                'has_face': False,
                'message': 'Missing profile_photo or uploaded_photo'
            }), 400
        
        # Convert base64 to images
        profile_image = base64_to_image(profile_photo_b64)
        uploaded_image = base64_to_image(uploaded_photo_b64)
        
        if profile_image is None or uploaded_image is None:
            return jsonify({
                'verified': False,
                'confidence': 0.0,
                'has_face': False,
                'message': 'Invalid image data'
            }), 400
        
        # CRITICAL: Check if uploaded image contains a face
        has_face = detect_face_in_image(uploaded_image)
        
        if not has_face:
            return jsonify({
                'verified': False,
                'confidence': 0.0,
                'has_face': False,
                'message': 'No face detected in uploaded image'
            }), 200
        
        # Check if profile image contains a face
        profile_has_face = detect_face_in_image(profile_image)
        
        if not profile_has_face:
            return jsonify({
                'verified': False,
                'confidence': 0.0,
                'has_face': True,
                'message': 'No face detected in profile image'
            }), 200
        
        # Compare faces using DeepSeek AI (replace with your implementation)
        similarity = compare_faces(profile_image, uploaded_image)
        
        # Threshold for verification (adjust as needed)
        threshold = 0.75
        verified = similarity >= threshold
        
        return jsonify({
            'verified': verified,
            'confidence': float(similarity),
            'has_face': True,
            'message': 'Face verification completed' if verified else 'Faces do not match'
        }), 200
        
    except Exception as e:
        print(f"Error in verify_face: {e}")
        return jsonify({
            'verified': False,
            'confidence': 0.0,
            'has_face': False,
            'message': f'Server error: {str(e)}'
        }), 500


@app.route('/health', methods=['GET'])
def health():
    """Health check endpoint"""
    return jsonify({
        'status': 'ok',
        'service': 'Face Verification API'
    }), 200


if __name__ == '__main__':
    print("Starting Flask Face Verification API...")
    print("Endpoint: http://localhost:5000/api/verify-face")
    print("Health check: http://localhost:5000/health")
    app.run(host='0.0.0.0', port=5000, debug=True)

