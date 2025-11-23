# Quick Start: Flask Face Verification API

## The Problem
You're seeing: **"Face verification service is temporarily unavailable. Please ensure the Flask API is running and try again later."**

This means the Flask API microservice needs to be started.

## Quick Fix (3 Steps)

### Step 1: Install Python Dependencies
Open a **new terminal window** and run:

```bash
pip install flask flask-cors opencv-python Pillow numpy
```

Or if you have a requirements file:
```bash
pip install -r requirements_flask.txt
```

### Step 2: Start the Flask API
In the same terminal, navigate to your project directory and run:

```bash
python flask_api_example.py
```

You should see:
```
Starting Flask Face Verification API...
Endpoint: http://localhost:5000/api/verify-face
Health check: http://localhost:5000/health
 * Running on http://0.0.0.0:5000
```

### Step 3: Keep It Running
**Important:** Keep this terminal window open! The Flask API must stay running while you use the Laravel application.

## Verify It's Working

In a **different terminal**, test the connection:

```bash
php artisan flask:test
```

You should see:
```
✅ Flask API is reachable!
```

Or test directly:
```bash
curl http://localhost:5000/health
```

## Configuration

The Flask API runs on `http://localhost:5000` by default.

If you need to change the port, update:
1. `flask_api_example.py` (line 190): Change `port=5000`
2. `.env` file: Add `PHOTO_VERIFICATION_ENDPOINT=http://localhost:YOUR_PORT/api/verify-face`

## Troubleshooting

### Port 5000 Already in Use
If you get "Address already in use", either:
- Stop the other service using port 5000
- Change the Flask API port (see Configuration above)

### Python Not Found
Make sure Python is installed:
```bash
python --version
```

If that doesn't work, try:
```bash
python3 --version
python3 flask_api_example.py
```

### Module Not Found Errors
Install missing packages:
```bash
pip install flask flask-cors opencv-python Pillow numpy
```

## For Development

**Keep Flask API running in a separate terminal window** while developing. You can minimize it, but don't close it.

## For Production

In production, use a process manager like:
- **Gunicorn** (recommended)
- **Supervisor**
- **PM2**

Example with Gunicorn:
```bash
pip install gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 flask_api_example:app
```

