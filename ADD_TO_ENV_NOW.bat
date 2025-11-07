@echo off
echo ========================================
echo   ADD GOOGLE CREDENTIALS TO .env FILE
echo ========================================
echo.
echo This script will help you add the credentials line to your .env file.
echo.
echo Step 1: The .env file will open in Notepad
echo Step 2: Scroll to the bottom
echo Step 3: Add this line:
echo.
echo GOOGLE_APPLICATION_CREDENTIALS=C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage/app/google-credentials.json
echo.
echo Step 4: Save and close
echo.
pause
notepad .env
echo.
echo ========================================
echo   Next Steps:
echo ========================================
echo 1. Get Google Cloud credentials from: https://console.cloud.google.com/
echo 2. Save the JSON file as: storage/app/google-credentials.json
echo 3. Run: php artisan config:clear
echo 4. Run: php artisan google:check
echo.
pause

