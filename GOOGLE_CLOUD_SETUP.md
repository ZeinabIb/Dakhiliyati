# Google Cloud Vision API Setup - Quick Guide

## Step 1: Get Google Cloud Credentials

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. **Enable Cloud Vision API:**
   - Go to "APIs & Services" > "Library"
   - Search for "Cloud Vision API"
   - Click "Enable"

4. **Create Service Account:**
   - Go to "APIs & Services" > "Credentials"
   - Click "Create Credentials" > "Service Account"
   - Name: `id-reader-ocr` (or any name)
   - Role: `Cloud Vision API User`
   - Click "Create and Continue" > "Done"

5. **Download JSON Key:**
   - Click on the created service account
   - Go to "Keys" tab
   - Click "Add Key" > "Create new key"
   - Choose "JSON" format
   - Download the file (e.g., `google-credentials.json`)

## Step 2: Add Credentials to Your Project

### Option A: Using File Path (Recommended)

1. Place the downloaded JSON file in your project:
   - Recommended location: `storage/app/google-credentials.json`
   - Or any secure location on your computer

2. Open your `.env` file in the project root

3. Add this line (replace with your actual path):
   ```env
   GOOGLE_APPLICATION_CREDENTIALS=C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage\app\google-credentials.json
   ```

### Option B: Using JSON String

1. Open the downloaded JSON file
2. Copy the entire contents (it's all on one line or multiple lines)
3. Open your `.env` file
4. Add this line (paste the JSON on one line):
   ```env
   GOOGLE_CREDENTIALS_JSON={"type":"service_account","project_id":"your-project-id","private_key_id":"...","private_key":"-----BEGIN PRIVATE KEY-----\n...\n-----END PRIVATE KEY-----\n","client_email":"...","client_id":"...","auth_uri":"https://accounts.google.com/o/oauth2/auth","token_uri":"https://oauth2.googleapis.com/token","auth_provider_x509_cert_url":"https://www.googleapis.com/oauth2/v1/certs","client_x509_cert_url":"..."}
   ```

## Step 3: Clear Config Cache

After adding the credentials, run:
```bash
php artisan config:clear
```

## Step 4: Test

1. Go to `/admin/id-reader`
2. Upload an ID image
3. The OCR should work now!

## Troubleshooting

### Error: "Google Cloud Vision API not configured"
- Make sure you added the credentials to `.env`
- Check the file path is correct (use forward slashes `/` or double backslashes `\\`)
- Run `php artisan config:clear`

### Error: "Invalid credentials"
- Verify the JSON file is valid
- Check the service account has "Cloud Vision API User" role
- Ensure the Vision API is enabled in your GCP project

### Error: "Permission denied"
- Check file permissions on the credentials file
- Make sure the path is accessible

## Pricing

- **Free tier:** First 1,000 requests per month
- **After free tier:** $1.50 per 1,000 requests

More info: https://cloud.google.com/vision/pricing

