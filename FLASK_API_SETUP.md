# Flask API Setup Guide

## Overview
The Laravel application requires a Flask API microservice for face verification. The Flask API handles AI-based face comparison using DeepSeek AI.

## Quick Start

### 1. Install Python Dependencies

```bash
pip install -r requirements_flask.txt
```

Or install manually:
```bash
pip install flask flask-cors opencv-python Pillow numpy
```

### 2. Start the Flask API

```bash
python flask_api_example.py
```

The API will start on `http://localhost:5000`

### 3. Test the Connection

From your Laravel project, run:
```bash
php artisan flask:test
```

## API Endpoint

**URL:** `http://localhost:5000/api/verify-face`  
**Method:** `POST`  
**Content-Type:** `application/json`

### Request Format
```json
{
  "profile_photo": "base64_string_without_data_prefix",
  "uploaded_photo": "base64_string_without_data_prefix"
}
```

### Response Format
```json
{
  "verified": true/false,
  "confidence": 0.0-1.0,
  "has_face": true/false,
  "message": "Optional message"
}
```

## Configuration

### Laravel Configuration

Add to your `.env` file:
```env
PHOTO_VERIFICATION_ENDPOINT=http://localhost:5000/api/verify-face
```

Or use the default (already configured in `config/services.php`):
- Default: `http://localhost:5000/api/verify-face`

## Important Security Features

1. **Face Detection Required**: The API must check if the uploaded image contains a face
   - If `has_face: false`, Laravel will reject the upload immediately
   - This prevents cat images, non-face images, etc. from being accepted

2. **No Fallbacks**: Laravel will NOT accept uploads if Flask API is unavailable
   - This ensures security - no insecure local comparisons

3. **Confidence Threshold**: The API should return a confidence score (0.0-1.0)
   - Laravel uses this to determine if faces match

## Example Flask API Implementation

See `flask_api_example.py` for a complete example. You need to:

1. **Replace face detection** with your DeepSeek AI implementation:
   ```python
   def detect_face_in_image(image):
       # TODO: Use DeepSeek AI to detect faces
       # Return True if face detected, False otherwise
       pass
   ```

2. **Replace face comparison** with your DeepSeek AI implementation:
   ```python
   def compare_faces(image1, image2):
       # TODO: Use DeepSeek AI to compare faces
       # Return similarity score (0.0-1.0)
       pass
   ```

## Testing

### Test Flask API Directly

```bash
# Health check
curl http://localhost:5000/health

# Test face verification (with dummy data)
curl -X POST http://localhost:5000/api/verify-face \
  -H "Content-Type: application/json" \
  -d '{
    "profile_photo": "base64_encoded_image",
    "uploaded_photo": "base64_encoded_image"
  }'
```

### Test from Laravel

```bash
php artisan flask:test
```

## Troubleshooting

### Error: "Face verification service is temporarily unavailable"

**Cause:** Flask API is not running or not accessible

**Solution:**
1. Check if Flask API is running:
   ```bash
   curl http://localhost:5000/health
   ```

2. Start Flask API:
   ```bash
   python flask_api_example.py
   ```

3. Check the endpoint in Laravel:
   ```bash
   php artisan flask:test
   ```

### Error: "Cannot connect to Flask API"

**Possible causes:**
- Flask API is not running
- Wrong port (should be 5000)
- Firewall blocking connection
- Wrong endpoint URL in `.env`

**Solution:**
1. Verify Flask API is running on port 5000
2. Check `.env` file has correct `PHOTO_VERIFICATION_ENDPOINT`
3. Test connection: `php artisan flask:test`

### Error: "No face detected in uploaded image"

**Cause:** Flask API correctly detected that the image doesn't contain a face

**Solution:** This is working as intended! Upload a clear photo of a person's face.

## Production Deployment

For production, you should:

1. **Use a production WSGI server** (e.g., Gunicorn):
   ```bash
   pip install gunicorn
   gunicorn -w 4 -b 0.0.0.0:5000 flask_api_example:app
   ```

2. **Update Laravel `.env`** with production URL:
   ```env
   PHOTO_VERIFICATION_ENDPOINT=http://your-flask-server:5000/api/verify-face
   ```

3. **Add authentication/API keys** for security

4. **Use HTTPS** in production

## Next Steps

1. Replace the placeholder face detection/comparison in `flask_api_example.py` with your DeepSeek AI implementation
2. Test with real images
3. Deploy to production server
4. Update Laravel `.env` with production endpoint

