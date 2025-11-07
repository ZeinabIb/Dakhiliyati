@echo off
echo Opening .env file in Notepad...
echo.
echo INSTRUCTIONS:
echo 1. Scroll to the BOTTOM of the file
echo 2. Add this EXACT line:
echo.
echo GOOGLE_APPLICATION_CREDENTIALS=C:\Users\zahra\OneDrive\Desktop\lau\project\dakhiliyati\dakhiliyati\storage/app/google-credentials.json
echo.
echo 3. Save the file (Ctrl+S)
echo 4. Close Notepad
echo.
echo Press any key to open .env file...
pause >nul
notepad .env
echo.
echo Done! Now run: php artisan config:clear

