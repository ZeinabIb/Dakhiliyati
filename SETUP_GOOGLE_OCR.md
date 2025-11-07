# QUICK FIX - Add Google Cloud Credentials

## Step 1: Open your .env file
Location: `C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\.env`

## Step 2: Add this line at the END of the file:

```env
GOOGLE_APPLICATION_CREDENTIALS=C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage\app\google-credentials.json
```

## Step 3: Get Google Cloud Credentials

### Quick Setup (5 minutes):

1. **Go to:** https://console.cloud.google.com/
2. **Create/Select Project**
3. **Enable API:**
   - Click "APIs & Services" > "Library"
   - Search "Cloud Vision API"
   - Click "Enable"

4. **Create Service Account:**
   - Click "APIs & Services" > "Credentials"
   - Click "Create Credentials" > "Service Account"
   - Name: `id-reader`
   - Role: `Cloud Vision API User`
   - Click "Create and Continue" > "Done"

5. **Download Key:**
   - Click on the service account you just created
   - Go to "Keys" tab
   - Click "Add Key" > "Create new key"
   - Choose "JSON"
   - Download the file

6. **Save the file:**
   - Rename it to `google-credentials.json`
   - Place it in: `C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage\app\`

## Step 4: Clear cache
Run: `php artisan config:clear`

## Step 5: Test
Upload an ID image - it should work now!

---

**Note:** First 1,000 requests per month are FREE with Google Cloud Vision API.

