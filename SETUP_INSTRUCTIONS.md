# User Login System - Quick Setup Guide

## 🚀 Quick Start

### Step 1: Update Your Database

Run the migration script to add the necessary columns to your users table:

```sql
-- Option A: Run the migration file
SOURCE database/migrate_users_table.sql;

-- Option B: Or execute these commands directly in MySQL:
USE gossip_db;

ALTER TABLE users 
ADD COLUMN IF NOT EXISTS full_name VARCHAR(100) AFTER password,
ADD COLUMN IF NOT EXISTS profile_picture VARCHAR(255) AFTER full_name,
ADD COLUMN IF NOT EXISTS oauth_provider ENUM('local', 'google') DEFAULT 'local' AFTER profile_picture,
ADD COLUMN IF NOT EXISTS oauth_id VARCHAR(255) AFTER oauth_provider,
ADD COLUMN IF NOT EXISTS email_verified BOOLEAN DEFAULT FALSE AFTER oauth_id,
ADD COLUMN IF NOT EXISTS status ENUM('active', 'suspended') DEFAULT 'active' AFTER email_verified,
ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL AFTER role,
ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at;

ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NULL;
ALTER TABLE users ADD INDEX IF NOT EXISTS idx_oauth (oauth_provider, oauth_id);
UPDATE users SET oauth_provider = 'local' WHERE oauth_provider IS NULL;
```

### Step 2: Test Basic Authentication

1. **Register a new account:**
   - Navigate to: `http://localhost/gossip1/register.php`
   - Fill in the registration form
   - Submit to create your account

2. **Login:**
   - Navigate to: `http://localhost/gossip1/login.php`
   - Enter your username/email and password
   - Click Login

3. **View Profile:**
   - After login, you'll be redirected to your profile
   - Or navigate to: `http://localhost/gossip1/profile.php`

4. **Logout:**
   - Click on your username in the navigation
   - Select "Logout" from the dropdown

### Step 3: Configure Google OAuth (Optional)

If you want to enable Google login:

1. **Get Google OAuth Credentials:**
   - Visit: https://console.developers.google.com/
   - Create a new project or select existing
   - Enable Google+ API
   - Create OAuth 2.0 credentials
   - Add authorized redirect URI: `http://localhost/gossip1/google_callback.php`

2. **Update Configuration:**
   - Open: `includes/google_config.php`
   - Replace `YOUR_GOOGLE_CLIENT_ID_HERE` with your actual Client ID
   - Replace `YOUR_GOOGLE_CLIENT_SECRET_HERE` with your actual Client Secret

3. **Test Google Login:**
   - Navigate to login or register page
   - Click "Sign in with Google" button
   - Authorize the application
   - You'll be redirected back to your profile

For detailed Google OAuth setup, see: `GOOGLE_OAUTH_SETUP.md`

## 📁 Files Created

### Core Authentication Files:
- `register.php` - User registration page
- `login.php` - User login page
- `logout.php` - Logout handler
- `profile.php` - User profile/dashboard
- `forgot_password.php` - Password reset placeholder

### Google OAuth Files:
- `google_login.php` - Initiates Google OAuth flow
- `google_callback.php` - Handles Google OAuth callback
- `includes/google_config.php` - Google OAuth configuration

### Database Files:
- `database/migrate_users_table.sql` - Database migration script
- `database/schema.sql` - Updated with new user fields

### Documentation:
- `USER_LOGIN_SYSTEM.md` - Complete system documentation
- `GOOGLE_OAUTH_SETUP.md` - Google OAuth setup guide
- `SETUP_INSTRUCTIONS.md` - This file

## ✅ Features Included

### Traditional Authentication:
- ✅ User registration with username, email, password
- ✅ Login with username OR email
- ✅ Secure password hashing (bcrypt)
- ✅ "Remember me" functionality
- ✅ Profile management
- ✅ Password change
- ✅ Session management

### Google OAuth:
- ✅ One-click Google login
- ✅ Automatic account creation
- ✅ Profile picture sync
- ✅ Secure state token validation

### Security:
- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (input sanitization)
- ✅ CSRF protection (OAuth state tokens)
- ✅ Password requirements (min 6 characters)
- ✅ Email validation

### UI/UX:
- ✅ Responsive design (Bootstrap 5)
- ✅ Modern card-based layouts
- ✅ Font Awesome icons
- ✅ Brand color integration
- ✅ User-friendly error messages
- ✅ Success notifications

## 🔧 Configuration

### Site Configuration
All site settings are in `includes/config.php`:
- Site name, URL, email
- Brand colors
- Upload settings
- Session configuration

### Database Configuration
Database settings are in `includes/db_connect.php`:
- Host, username, password
- Database name

## 🎨 Customization

### Colors
Brand colors are defined in `includes/config.php`:
```php
define('PRIMARY_COLOR', '#FFD700');    // Gold
define('SECONDARY_COLOR', '#000000');  // Black
define('ACCENT_COLOR', '#FF1493');     // Deep Pink
```

### Styling
Additional styles can be added to:
- `assets/css/style.css` - Main stylesheet
- Inline styles in individual pages

## 🧪 Testing Checklist

- [ ] Register a new account
- [ ] Login with username
- [ ] Login with email
- [ ] Test "Remember me" checkbox
- [ ] Update profile information
- [ ] Change password
- [ ] Logout and login again
- [ ] Test Google login (if configured)
- [ ] Check navigation shows correct links
- [ ] Verify protected pages redirect to login

## 🐛 Troubleshooting

### Can't login after registration
- Check if password is being hashed correctly
- Verify database connection
- Check PHP error logs

### Google login not working
- Verify Client ID and Secret are correct
- Check redirect URI matches exactly
- Ensure Google+ API is enabled
- Review `GOOGLE_OAUTH_SETUP.md`

### Session issues
- Verify `session_start()` is called in config.php
- Check PHP session configuration
- Clear browser cookies and try again

### Database errors
- Run the migration script
- Check all required columns exist
- Verify database user has proper permissions

## 📚 Additional Resources

- **Full Documentation:** `USER_LOGIN_SYSTEM.md`
- **Google OAuth Guide:** `GOOGLE_OAUTH_SETUP.md`
- **Database Schema:** `database/schema.sql`

## 🔐 Security Notes

1. **Never commit sensitive data** (Google credentials, passwords)
2. **Use HTTPS in production**
3. **Regularly update dependencies**
4. **Monitor login attempts**
5. **Keep PHP and MySQL updated**

## 🎯 Next Steps

Consider implementing:
1. Email verification for new accounts
2. Password reset via email
3. Two-factor authentication (2FA)
4. Social login (Facebook, Twitter)
5. User roles and permissions
6. Activity logging
7. Rate limiting for login attempts

## 💡 Support

If you encounter issues:
1. Check the documentation files
2. Review error messages carefully
3. Check PHP error logs
4. Verify database structure
5. Test with a fresh account

---

**Congratulations!** Your user login system is ready to use. 🎉
