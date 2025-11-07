# Google Cloud Vision API Setup Checklist

Follow these steps in order to set up Google Cloud Vision API for the ID Reader.

## ✅ Step 1: Create a Project on Google Cloud

- [ ] Go to https://console.cloud.google.com/
- [ ] Sign in with your Google account
- [ ] Click "Select a project" > "New Project"
- [ ] Enter project name (e.g., "ID Reader")
- [ ] Click "Create"
- [ ] Wait for project creation to complete

**Status Check:** You should see your project name in the top bar.

---

## ✅ Step 2: Enable Cloud Vision API

- [ ] In Google Cloud Console, click "APIs & Services" > "Library"
- [ ] Search for "Cloud Vision API"
- [ ] Click on "Cloud Vision API"
- [ ] Click the "Enable" button
- [ ] Wait for API to be enabled (may take a minute)

**Status Check:** You should see "API enabled" message.

---

## ✅ Step 3: Create Service Account

- [ ] Go to "APIs & Services" > "Credentials"
- [ ] Click "Create Credentials" > "Service Account"
- [ ] Enter Service account name: `id-reader`
- [ ] Enter Service account ID: `id-reader` (auto-filled)
- [ ] Click "Create and Continue"
- [ ] Under "Grant this service account access to project":
  - Select role: `Cloud Vision API User` or `Cloud Vision API Client`
- [ ] Click "Continue" > "Done"

**Status Check:** You should see your service account in the list.

---

## ✅ Step 4: Download JSON Key

- [ ] Click on the service account you just created (id-reader)
- [ ] Go to the "Keys" tab
- [ ] Click "Add Key" > "Create new key"
- [ ] Select "JSON" as the key type
- [ ] Click "Create"
- [ ] The JSON file will download automatically

**Status Check:** You should have a JSON file downloaded (e.g., `id-reader-xxxxx.json`).

---

## ✅ Step 5: Place Credentials File

- [ ] Rename the downloaded file to: `google-credentials.json`
- [ ] Move it to: `C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage\app\`
- [ ] Verify the file exists at: `storage/app/google-credentials.json`

**Status Check:** Run: `php artisan google:check` - should show "Credentials file exists"

---

## ✅ Step 6: Configure .env File

- [ ] Open: `C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\.env`
- [ ] Add this line at the end of the file:
  ```env
  GOOGLE_APPLICATION_CREDENTIALS=C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage/app/google-credentials.json
  ```
- [ ] Save the file

**Status Check:** Run: `php artisan google:check` - should show "GOOGLE_APPLICATION_CREDENTIALS found"

---

## ✅ Step 7: Clear Configuration Cache

- [ ] Open terminal in your project directory
- [ ] Run: `php artisan config:clear`
- [ ] You should see: "Configuration cache cleared successfully"

**Status Check:** Run: `php artisan google:check` - should show "Config loaded"

---

## ✅ Step 8: Verify Setup

- [ ] Run: `php artisan google:check`
- [ ] All items should show ✅ (green checkmarks)
- [ ] Visit: http://127.0.0.1:8000/admin/id-reader/check-config
- [ ] Should show configuration details

**Status Check:** All checks should pass!

---

## ✅ Step 9: Test the ID Reader

- [ ] Go to: http://127.0.0.1:8000/admin/id-reader
- [ ] Upload an ID image (front or back)
- [ ] Should process without errors
- [ ] Fields should populate automatically

**Status Check:** No error messages, fields populate with data!

---

## Troubleshooting

### Error: "Credentials file NOT FOUND"
- Verify the file path in .env is correct
- Check that the file exists at that location
- Use forward slashes `/` or double backslashes `\\` in Windows paths

### Error: "Config not loaded"
- Run: `php artisan config:clear`
- Verify .env file is saved
- Check for typos in the .env file

### Error: "Permission denied"
- Check file permissions on the JSON file
- Make sure the file is readable

### Still having issues?
- Visit: http://127.0.0.1:8000/admin/id-reader/diagnose
- Check: http://127.0.0.1:8000/admin/id-reader/check-config
- Review: SETUP_GOOGLE_OCR.md

---

## Quick Command Reference

```bash
# Check configuration
php artisan google:check

# Clear config cache
php artisan config:clear

# Check routes
php artisan route:list --name=admin.id-reader
```

---

**Note:** Google Cloud Vision API offers 1,000 free requests per month. After that, it's $1.50 per 1,000 requests.

