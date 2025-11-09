# Face++ API Setup - Best Face Recognition

Face++ is one of the most accurate face recognition APIs available. It's specialized in face recognition and provides excellent results.

## Step 1: Get Face++ API Credentials

1. **Go to Face++ Website:**
   - Visit: https://www.faceplusplus.com/
   - Click "Sign Up" or "Login"

2. **Create Account:**
   - Sign up for a free account
   - Verify your email

3. **Get API Keys:**
   - Go to: https://console.faceplusplus.com/app/apikey/list
   - Click "Create API Key"
   - Copy your **API Key** and **API Secret**

## Step 2: Add to Your .env File

Open your `.env` file and add these lines:

```env
FACEPLUSPLUS_API_KEY=your_api_key_here
FACEPLUSPLUS_API_SECRET=your_api_secret_here
FACEPLUSPLUS_API_URL=https://api-us.faceplusplus.com/facepp/v3
```

**Replace:**
- `your_api_key_here` with your actual API Key
- `your_api_secret_here` with your actual API Secret

## Step 3: Clear Cache

Run this command:
```bash
php artisan config:clear
```

## Step 4: Test

Try logging in - Face++ will automatically be used for face recognition!

## Pricing

- **Free Tier:** 1,000 API calls per month
- **Paid Plans:** Start at $0.001 per call after free tier
- Very affordable and accurate!

## Why Face++?

- ✅ **Most Accurate:** Specialized in face recognition
- ✅ **Fast:** Quick response times
- ✅ **Reliable:** Industry-leading technology
- ✅ **Easy Setup:** Simple API integration
- ✅ **Free Tier:** 1,000 calls/month free

## API Endpoints

The system uses:
- **Detect API:** Detects faces in images
- **Compare API:** Compares two faces and returns similarity score

## Support

If you need help:
- Face++ Documentation: https://console.faceplusplus.com/documents/5679127
- Face++ Support: support@faceplusplus.com

