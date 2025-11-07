# How to Enable GD Extension in PHP

The GD extension is required for face image extraction from ID cards. Currently, it's not enabled on your system.

## For Windows (XAMPP/WAMP/Laragon)

1. **Find your `php.ini` file:**
   - Run: `php --ini` to find the location
   - Or check: `C:\xampp\php\php.ini` (XAMPP)
   - Or check: `C:\wamp64\bin\php\php8.x.x\php.ini` (WAMP)
   - Or check: `C:\laragon\bin\php\php-8.x.x\php.ini` (Laragon)

2. **Open `php.ini` in a text editor**

3. **Find this line (it should be commented with `;`):**
   ```ini
   ;extension=gd
   ```

4. **Remove the semicolon to uncomment it:**
   ```ini
   extension=gd
   ```

5. **Save the file**

6. **Restart your web server** (Apache/Nginx)

7. **Verify it's enabled:**
   ```bash
   php -m | findstr /i gd
   ```
   Or:
   ```bash
   php -r "echo function_exists('imagecreatefromstring') ? 'GD enabled!' : 'GD NOT enabled';"
   ```

## For Laravel Valet/Homestead

GD should already be enabled. If not, you may need to install it:
```bash
sudo apt-get install php-gd
sudo service php-fpm restart
```

## Note

- If GD is not enabled, the application will still work, but face extraction from ID cards will be skipped.
- All other functionality (saving ID data, OCR, etc.) will work normally.
- You can enable GD later and face extraction will automatically work.

