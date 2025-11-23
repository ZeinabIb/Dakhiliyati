# Migrate from SQLite to MySQL

This guide will help you migrate your database from SQLite to MySQL.

## Prerequisites

1. **MySQL Server installed and running**
   - Download: https://dev.mysql.com/downloads/mysql/
   - Or use XAMPP/WAMP which includes MySQL

2. **MySQL credentials** (username, password, host)

3. **Backup your current SQLite database** (if you have important data)

---

## Step 1: Create MySQL Database

### Option A: Using MySQL Command Line

```bash
mysql -u root -p
```

Then run:
```sql
CREATE DATABASE dakhiliyati CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dakhiliyati_user'@'localhost' IDENTIFIED BY 'your_password_here';
GRANT ALL PRIVILEGES ON dakhiliyati.* TO 'dakhiliyati_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Option B: Using phpMyAdmin

1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Click "New" to create a new database
3. Database name: `dakhiliyati`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

---

## Step 2: Update .env File

Open your `.env` file and update these lines:

```env
# Change from SQLite to MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dakhiliyati
DB_USERNAME=root
DB_PASSWORD=your_mysql_password_here
```

**Important:** 
- Replace `your_mysql_password_here` with your actual MySQL password
- If you created a specific user (like `dakhiliyati_user`), use that username instead of `root`

---

## Step 3: Test Database Connection

Run this command to test the connection:

```bash
php artisan db:show
```

If successful, you'll see your database connection details.

If you get an error, check:
- MySQL server is running
- Database name is correct
- Username and password are correct
- User has proper permissions

---

## Step 4: Run Migrations

Now run all migrations to create tables in MySQL:

```bash
php artisan migrate:fresh
```

**Warning:** `migrate:fresh` will drop all tables and recreate them. If you have existing data you want to keep, use `migrate` instead.

---

## Step 5: Seed Database

Seed your database with roles and test users:

```bash
php artisan db:seed
```

Or seed specific seeders:

```bash
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=WorkflowTestSeeder
```

---

## Step 6: Verify Migration

Check that everything works:

```bash
# Check database connection
php artisan db:show

# Check if tables exist
php artisan tinker
```

In tinker:
```php
DB::connection()->getDatabaseName(); // Should show 'dakhiliyati'
DB::table('users')->count(); // Should show number of users
DB::table('roles')->count(); // Should show number of roles
```

---

## Optional: Migrate Existing Data from SQLite

If you have important data in SQLite that you want to keep:

### Step 1: Export SQLite Data

```bash
# Create a backup
cp database/database.sqlite database/database.sqlite.backup
```

### Step 2: Export to SQL

You can use a tool like DB Browser for SQLite to export data, or use this PHP script:

```php
// Create a temporary export script
php artisan tinker
```

Then manually export important tables, or use a migration script.

### Step 3: Import to MySQL

Import the exported data into MySQL using phpMyAdmin or MySQL command line.

---

## Troubleshooting

### Error: "Access denied for user"
- Check username and password in .env
- Verify MySQL user has proper permissions
- Try using `root` user temporarily

### Error: "Unknown database"
- Make sure database exists: `CREATE DATABASE dakhiliyati;`
- Check database name in .env matches

### Error: "PDOException: could not find driver"
- Install PHP MySQL extension:
  ```bash
  # Windows (XAMPP): Usually already installed
  # Linux:
  sudo apt-get install php-mysql
  # macOS:
  brew install php-mysql
  ```

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- MySQL server is not running
- Start MySQL service:
  ```bash
  # Windows: Start MySQL service from Services
  # Linux:
  sudo service mysql start
  # macOS:
  brew services start mysql
  ```

### Foreign Key Constraints Error
- Make sure you're using `utf8mb4_unicode_ci` collation
- Check that all migrations run in correct order

---

## Quick Migration Script

I'll create a helper script to automate some of these steps. See `migrate-to-mysql.php` in the project root.

---

## After Migration

1. ✅ Test the application
2. ✅ Verify all tables exist
3. ✅ Check that seeders ran correctly
4. ✅ Test workflow functionality
5. ✅ Remove SQLite database file (optional): `rm database/database.sqlite`

---

## Rollback (if needed)

If you need to go back to SQLite:

1. Update .env:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

2. Restore SQLite backup if you have one

---

## Notes

- **Performance:** MySQL is generally faster for production use
- **Features:** MySQL supports more advanced features than SQLite
- **Concurrency:** MySQL handles concurrent connections better
- **Backup:** MySQL has better backup/restore tools

