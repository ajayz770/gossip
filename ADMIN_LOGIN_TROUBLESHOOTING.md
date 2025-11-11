# Admin Login Troubleshooting Guide

## Error: "Invalid username or password!"

This error means the login credentials don't match what's in the database. Here's how to fix it:

---

## 🚀 Quick Fix (RECOMMENDED)

### Step 1: Run the Fix Script

Open in your browser:
```
http://localhost/gossip1/fix_admin_login.php
```

This script will:
- ✅ Create admin user if it doesn't exist
- ✅ Reset admin password if it exists
- ✅ Set status to 'active'
- ✅ Verify everything works

### Step 2: Login

After running the fix script:
1. Go to: `http://localhost/gossip1/admin/login.php`
2. Use these credentials:
   - **Username:** `admin`
   - **Password:** `admin123`
3. Click "Login to Dashboard"

### Step 3: Delete Security Files

After successful login, **delete these files**:
- `fix_admin_login.php`
- `check_admin.php`
- `create_admin.php`

---

## 🔍 Diagnostic Tool

If the quick fix doesn't work, run the diagnostic tool:

```
http://localhost/gossip1/check_admin.php
```

This will check:
1. ✅ Database connection
2. ✅ Users table exists
3. ✅ Admin users in database
4. ✅ Password verification
5. ✅ Session configuration
6. ✅ Login simulation

The tool will tell you exactly what's wrong and how to fix it.

---

## 🛠️ Manual Fixes

### Fix 1: Create Admin User (SQL)

If no admin exists, run this in phpMyAdmin or MySQL:

```sql
USE gossip_db;

-- Delete old admin if exists
DELETE FROM users WHERE username = 'admin';

-- Create new admin
INSERT INTO users (username, email, password, full_name, role, status, email_verified) 
VALUES (
    'admin', 
    'admin@gossipsite.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    'Administrator', 
    'admin', 
    'active', 
    TRUE
);
```

**Credentials:**
- Username: `admin`
- Password: `admin123`

### Fix 2: Reset Admin Password

If admin exists but password is wrong:

```sql
USE gossip_db;

-- Reset password to 'admin123'
UPDATE users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    status = 'active'
WHERE username = 'admin';
```

### Fix 3: Activate Suspended Account

If account is suspended:

```sql
UPDATE users 
SET status = 'active' 
WHERE username = 'admin';
```

### Fix 4: Check Admin Role

Make sure user has admin role:

```sql
UPDATE users 
SET role = 'admin' 
WHERE username = 'admin';
```

---

## 📋 Common Issues & Solutions

### Issue 1: "No admin users found"

**Cause:** Admin user doesn't exist in database

**Solution:**
1. Run `fix_admin_login.php`
2. Or run SQL: `SOURCE database/create_admin_user.sql;`
3. Or use the SQL from Fix 1 above

### Issue 2: "Password verification failed"

**Cause:** Password hash in database doesn't match 'admin123'

**Solution:**
1. Run `fix_admin_login.php` to reset password
2. Or use SQL from Fix 2 above
3. Or create new admin with correct password

### Issue 3: "Account is suspended"

**Cause:** Admin account status is 'suspended'

**Solution:**
```sql
UPDATE users SET status = 'active' WHERE username = 'admin';
```

### Issue 4: "User not found"

**Cause:** Username is incorrect or user doesn't exist

**Solution:**
1. Check exact username in database:
   ```sql
   SELECT username FROM users WHERE role = 'admin';
   ```
2. Use exact username shown (case-sensitive)
3. Or create new admin user

### Issue 5: "Table 'users' doesn't exist"

**Cause:** Database schema not created

**Solution:**
```sql
SOURCE database/schema.sql;
```

### Issue 6: "Cannot connect to database"

**Cause:** Database connection settings wrong

**Solution:**
1. Check `includes/db_connect.php`
2. Verify MySQL is running
3. Check database name, username, password
4. Test connection in phpMyAdmin

---

## 🔐 Password Information

### Default Password Hash

The password hash for `admin123` is:
```
$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```

This is a bcrypt hash that can be verified with PHP's `password_verify()` function.

### Generate New Password Hash

To create a hash for a different password, use PHP:

```php
<?php
$password = 'your_new_password';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo $hash;
?>
```

Then update the database:
```sql
UPDATE users SET password = 'YOUR_GENERATED_HASH' WHERE username = 'admin';
```

---

## 🧪 Testing Login

### Test 1: Check Admin Exists

```sql
SELECT id, username, email, role, status 
FROM users 
WHERE username = 'admin' AND role = 'admin';
```

**Expected:** Should return 1 row with status = 'active'

### Test 2: Verify Password

Run `check_admin.php` to test password verification automatically.

### Test 3: Manual Login Test

1. Clear browser cache and cookies
2. Go to admin login page
3. Enter: username = `admin`, password = `admin123`
4. Click login
5. Should redirect to dashboard

---

## 📊 Database Verification

### Check All Admin Users

```sql
SELECT * FROM users WHERE role = 'admin';
```

### Count Admin Users

```sql
SELECT COUNT(*) as admin_count FROM users WHERE role = 'admin';
```

### Check Active Admins

```sql
SELECT username, email, status 
FROM users 
WHERE role = 'admin' AND status = 'active';
```

---

## 🔄 Complete Reset

If nothing works, do a complete reset:

### Step 1: Backup Data (Optional)
```sql
-- Backup posts
CREATE TABLE posts_backup AS SELECT * FROM posts;

-- Backup other important tables
```

### Step 2: Drop and Recreate Users Table
```sql
DROP TABLE IF EXISTS users;

-- Then run schema.sql
SOURCE database/schema.sql;
```

### Step 3: Create Admin
```sql
SOURCE database/create_admin_user.sql;
```

### Step 4: Test Login
Use credentials: `admin` / `admin123`

---

## 🎯 Checklist

Before contacting support, verify:

- [ ] Database is running (MySQL/MariaDB)
- [ ] Database `gossip_db` exists
- [ ] Table `users` exists
- [ ] Admin user exists in database
- [ ] Admin user has `role = 'admin'`
- [ ] Admin user has `status = 'active'`
- [ ] Password hash is correct
- [ ] Using correct username (case-sensitive)
- [ ] Using correct password
- [ ] Browser cookies enabled
- [ ] PHP sessions working
- [ ] No PHP errors in error log

---

## 🆘 Still Not Working?

### Enable Error Display

Add to top of `admin/login.php`:

```php
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
```

### Check PHP Error Log

Location varies by system:
- XAMPP: `C:\xampp\php\logs\php_error_log`
- Linux: `/var/log/php_error.log`
- Check `phpinfo()` for exact location

### Check Browser Console

1. Open browser DevTools (F12)
2. Go to Console tab
3. Look for JavaScript errors
4. Go to Network tab
5. Check login request/response

### Database Connection Test

Create `test_db.php`:

```php
<?php
require_once 'includes/db_connect.php';
if ($conn) {
    echo "✅ Database connected!";
    echo "<br>Database: " . DB_NAME;
} else {
    echo "❌ Connection failed: " . mysqli_connect_error();
}
?>
```

---

## 📞 Support Resources

### Tools Provided

1. **fix_admin_login.php** - Automatic fix
2. **check_admin.php** - Diagnostic tool
3. **create_admin.php** - Create admin user
4. **database/create_admin_user.sql** - SQL script

### Documentation

- `ADMIN_LOGIN_FIX.md` - Quick fix guide
- `ADMIN_MANAGEMENT_GUIDE.md` - Admin management
- `USER_LOGIN_SYSTEM.md` - User system docs

---

## ✅ Success Indicators

You'll know it's fixed when:

1. ✅ `check_admin.php` shows all green checkmarks
2. ✅ Login redirects to dashboard (not back to login)
3. ✅ Dashboard shows "Welcome, admin"
4. ✅ Sidebar navigation is visible
5. ✅ No error messages appear

---

## 🔒 Security After Fix

Once login works:

1. ✅ **Delete diagnostic files:**
   - `fix_admin_login.php`
   - `check_admin.php`
   - `create_admin.php`
   - `test_db.php` (if created)

2. ✅ **Change default password:**
   - Login to admin panel
   - Go to Manage Admins
   - Reset password to something secure

3. ✅ **Update admin email:**
   - Use your real email address
   - For password recovery

4. ✅ **Create backup admin:**
   - Add second admin account
   - In case you forget password

---

**Need more help?** Run the diagnostic tool: `http://localhost/gossip1/check_admin.php`

It will tell you exactly what's wrong! 🔍
