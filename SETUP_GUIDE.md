# 🚀 Quick Setup Guide - LankaBuzz Gossip Website

## ⚡ Quick Start (5 Minutes)

### Step 1: Database Setup
1. Open **phpMyAdmin** or MySQL command line
2. Create a new database: `gossip_db`
3. Import the file: `database/schema.sql`
   - In phpMyAdmin: Click "Import" → Choose file → Click "Go"
   - Or via command line: `mysql -u root -p gossip_db < database/schema.sql`

### Step 2: Configure Database Connection
1. Open `includes/db_connect.php`
2. Update these lines:
```php
define('DB_HOST', 'localhost');     // Usually 'localhost'
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', '');              // Your MySQL password
define('DB_NAME', 'gossip_db');     // Database name
```

### Step 3: Configure Site Settings
1. Open `includes/config.php`
2. Update:
```php
define('SITE_NAME', 'LankaBuzz');              // Your site name
define('SITE_URL', 'http://localhost/gossip1'); // Your site URL
define('ADMIN_EMAIL', 'admin@lankabuzz.com');  // Your email
```

### Step 4: Set Folder Permissions
Make the uploads folder writable:
- **Windows XAMPP:** Right-click folder → Properties → Uncheck "Read-only"
- **Linux/Mac:** `chmod 755 assets/images/uploads/`

### Step 5: Access Your Site
- **Frontend:** http://localhost/gossip1
- **Admin Panel:** http://localhost/gossip1/admin
  - Username: `admin`
  - Password: `admin123`

**⚠️ CHANGE THE DEFAULT PASSWORD IMMEDIATELY!**

---

## 📝 Detailed Setup Instructions

### For XAMPP (Windows/Mac/Linux)

1. **Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install and start Apache + MySQL

2. **Copy Files**
   - Copy `gossip1` folder to `C:\xampp\htdocs\` (Windows)
   - Or `/Applications/XAMPP/htdocs/` (Mac)
   - Or `/opt/lampp/htdocs/` (Linux)

3. **Create Database**
   - Open browser: http://localhost/phpmyadmin
   - Click "New" to create database
   - Name it: `gossip_db`
   - Click "Import" tab
   - Choose file: `gossip1/database/schema.sql`
   - Click "Go"

4. **Configure Settings**
   - Edit `includes/db_connect.php` (see Step 2 above)
   - Edit `includes/config.php` (see Step 3 above)

5. **Test Installation**
   - Visit: http://localhost/gossip1
   - You should see the homepage with sample posts

### For cPanel Hosting

1. **Upload Files**
   - Compress `gossip1` folder to ZIP
   - Login to cPanel
   - Go to File Manager → public_html
   - Upload ZIP file
   - Extract it

2. **Create Database**
   - In cPanel, go to "MySQL Databases"
   - Create database: `yourusername_gossip`
   - Create user with password
   - Add user to database with ALL PRIVILEGES
   - Note down: database name, username, password

3. **Import Database**
   - Go to phpMyAdmin in cPanel
   - Select your database
   - Click "Import"
   - Choose `database/schema.sql`
   - Click "Go"

4. **Update Configuration**
   - Edit `includes/db_connect.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'yourusername_dbuser');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'yourusername_gossip');
   ```
   
   - Edit `includes/config.php`:
   ```php
   define('SITE_URL', 'https://yourdomain.com');
   ```

5. **Set Permissions**
   - In File Manager, right-click `assets/images/uploads/`
   - Change permissions to 755

6. **Test Your Site**
   - Visit: https://yourdomain.com
   - Admin: https://yourdomain.com/admin

---

## 🔧 Troubleshooting

### Problem: "Database connection failed"
**Solution:**
- Check database credentials in `includes/db_connect.php`
- Verify MySQL is running (XAMPP Control Panel)
- Make sure database `gossip_db` exists

### Problem: "Page not found" or "404 Error"
**Solution:**
- Check that mod_rewrite is enabled
- Verify `.htaccess` file exists
- Update `SITE_URL` in `includes/config.php`

### Problem: "Cannot upload images"
**Solution:**
- Check folder permissions: `assets/images/uploads/` should be writable (755)
- Verify PHP upload settings in `php.ini`:
  ```
  upload_max_filesize = 10M
  post_max_size = 10M
  ```

### Problem: "Headers already sent" error
**Solution:**
- Remove any spaces or text before `<?php` in PHP files
- Check for UTF-8 BOM encoding (save files as UTF-8 without BOM)

### Problem: Admin login not working
**Solution:**
- Clear browser cache and cookies
- Verify database has the default admin user
- Try resetting password in database:
  ```sql
  UPDATE users SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
  WHERE username = 'admin';
  ```
  (This resets password to: admin123)

---

## ✅ Post-Installation Checklist

- [ ] Database imported successfully
- [ ] Can access homepage
- [ ] Can login to admin panel
- [ ] Changed default admin password
- [ ] Updated site name and URL in config
- [ ] Tested image upload
- [ ] Checked all pages load correctly
- [ ] Tested user submission form
- [ ] Tested poll voting
- [ ] Newsletter subscription works
- [ ] Set up Google Analytics (optional)
- [ ] Added advertisement codes (optional)

---

## 🎨 Customization Quick Tips

### Change Site Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #FFD700;    /* Gold */
    --secondary-color: #000000;  /* Black */
    --accent-color: #FF1493;     /* Pink */
}
```

### Add New Category
Edit `includes/functions.php` → `get_categories()` function:
```php
return ['Fashion', 'Local', 'Social Media', 'Entertainment', 'YourNewCategory'];
```

### Change Site Logo
Replace `assets/images/logo.png` with your logo (recommended size: 200x60px)

### Update Social Media Links
Edit `includes/footer.php` and `includes/sidebar.php`

---

## 📊 Adding Content

### Create Your First Post
1. Login to admin panel
2. Click "Add New Post"
3. Fill in title, content, category
4. Upload featured image
5. Click "Publish Post"

### Manage User Submissions
1. Go to Admin → Submissions
2. Click "View" to see details
3. Click "Approve" to publish or "Reject" to decline

### Create a Poll
1. Go to Admin → Polls
2. Enter question and two options
3. Click "Create Poll"
4. Poll will appear in sidebar

---

## 🔒 Security Recommendations

1. **Change Admin Password**
   - Go to database → users table
   - Or create password change feature

2. **Enable HTTPS**
   - Get SSL certificate (free from Let's Encrypt)
   - Update SITE_URL to https://

3. **Regular Backups**
   - Backup database weekly
   - Backup files monthly

4. **Update PHP**
   - Keep PHP version updated (7.4+)

5. **Secure Admin Panel**
   - Consider adding IP whitelist
   - Use strong passwords
   - Enable two-factor authentication (custom implementation)

---

## 📞 Need Help?

### Common Resources
- **PHP Documentation:** https://www.php.net/docs.php
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **Bootstrap 5 Docs:** https://getbootstrap.com/docs/5.3/

### Check These First
1. Error logs: `xampp/apache/logs/error.log`
2. PHP errors: Enable in `php.ini` → `display_errors = On`
3. Browser console: F12 → Console tab

---

## 🎉 You're All Set!

Your gossip website is now ready to use. Start adding content and customizing it to match your brand!

**Next Steps:**
1. Add more posts
2. Customize design and colors
3. Set up Google Analytics
4. Add advertisement codes
5. Promote on social media
6. Engage with your audience

**Good luck with your gossip website! 🚀**
