# Simple Google Cloud Setup - Step by Step

## Step 1: Go to Google Cloud Console
https://console.cloud.google.com/

## Step 2: Create/Select Project
- Click "Select a project" → "New Project"
- Name: "ID Reader" (or any name)
- Click "Create"

## Step 3: Enable Cloud Vision API
- Click "APIs & Services" → "Library"
- Search: "Cloud Vision API"
- Click on it → Click "Enable"

## Step 4: Create Service Account
- Click "APIs & Services" → "Credentials"
- Click "Create Credentials" → "Service Account"
- Name: `id-reader`
- Click "Create and Continue"

## Step 5: Grant Access (Choose ONE option)

### Option A: Use Editor Role (Easiest - Recommended)
- In the role dropdown, select: **`Editor`**
- Click "Continue" → "Done"

### Option B: Skip Role (Add Later)
- Don't select any role
- Click "Continue" → "Done"
- After creation, click on the service account
- Go to "Permissions" tab
- Click "Grant Access"
- Search for "Vision" and select any Vision role

## Step 6: Download JSON Key
- Click on the service account you created
- Go to "Keys" tab
- Click "Add Key" → "Create new key"
- Select "JSON"
- Click "Create"
- File downloads automatically

## Step 7: Save the File
1. Find the downloaded file (usually in Downloads folder)
2. Rename it to: `google-credentials.json`
3. Move it to: `storage/app/google-credentials.json`

## Step 8: Verify
Run: `php artisan google:check`

Should show: ✅ Credentials file exists

## Step 9: Test
Upload an ID image - it should work!

---

**Troubleshooting:**
- If you can't find "Cloud Vision API User" role, use "Editor" role instead
- Editor role works perfectly and gives access to Vision API
- You can always change permissions later if needed

