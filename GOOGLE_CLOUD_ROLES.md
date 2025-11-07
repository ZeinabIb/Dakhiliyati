# Google Cloud Service Account Roles - Alternative Options

If you can't find "Cloud Vision API User", try these alternatives:

## Option 1: Search for the Role
1. In the "Grant this service account access to project" section
2. Click in the role dropdown/search box
3. Type: "Vision" or "Cloud Vision"
4. Look for any of these:
   - `Cloud Vision API User`
   - `Cloud Vision API Client`
   - `Cloud Vision API Service Agent`
   - `Service Account User` (if others don't appear)

## Option 2: Use Basic Roles (Works Too)
If Vision-specific roles don't appear, you can use:
- `Editor` (gives access to all APIs including Vision)
- `Viewer` + manually grant Vision API access later

## Option 3: Skip Role Assignment (You Can Add It Later)
1. Click "Create and Continue" without selecting a role
2. Click "Done"
3. After creating the service account:
   - Click on the service account you just created
   - Go to "Permissions" tab
   - Click "Grant Access"
   - Add role: Search for "Cloud Vision" and select any Vision-related role

## Option 4: Use Project Editor (Simplest)
1. Select role: `Editor`
2. This gives full access to all APIs including Vision API
3. Click "Continue" → "Done"

## Recommended: Option 4 (Editor Role)
This is the simplest and will definitely work. The Editor role has access to all Google Cloud services including Vision API.

---

**Note:** After creating the service account, you still need to:
1. Go to the service account
2. Click "Keys" tab
3. Create and download the JSON key
4. Save it as `google-credentials.json` in `storage/app/`

