# User Login System Documentation

## Overview

This gossip site now includes a complete user authentication system with:
- Traditional username/email/password registration and login
- Google OAuth 2.0 integration
- User profile management
- Password change functionality
- Session management

## Features

### 1. User Registration (`register.php`)
- Username (3-20 characters, unique)
- Email address (unique, validated)
- Password (minimum 6 characters, hashed with bcrypt)
- Optional full name
- Auto-login after successful registration
- Google Sign-up option

### 2. User Login (`login.php`)
- Login with username OR email
- Password verification
- "Remember me" option (30 days)
- Google Sign-in option
- Redirect to intended page after login

### 3. User Profile (`profile.php`)
- View and edit profile information
- Change password (for local accounts)
- Display account type (Local or Google)
- Profile picture support (for Google accounts)
- Account creation date

### 4. Google OAuth Integration
- One-click Google login
- Automatic account creation for new users
- Profile picture sync from Google
- Secure state token validation
- CSRF protection

### 5. Security Features
- Password hashing with `password_hash()` (bcrypt)
- Prepared statements to prevent SQL injection
- Input sanitization
- CSRF protection for OAuth
- Session-based authentication
- Secure password requirements

## Database Schema

The `users` table includes:
```sql
- id (Primary Key)
- username (Unique)
- email (Unique)
- password (Nullable for OAuth users)
- full_name
- profile_picture
- oauth_provider (local/google)
- oauth_id
- email_verified
- status (active/suspended)
- role (admin/user)
- last_login
- created_at
- updated_at
```

## File Structure

```
gossip1/
├── register.php              # User registration page
├── login.php                 # User login page
├── logout.php                # Logout handler
├── profile.php               # User profile/dashboard
├── google_login.php          # Google OAuth initiation
├── google_callback.php       # Google OAuth callback handler
├── includes/
│   ├── functions.php         # Authentication functions
│   ├── google_config.php     # Google OAuth configuration
│   └── header.php            # Updated with login/logout links
└── database/
    ├── schema.sql            # Updated database schema
    └── migrate_users_table.sql  # Migration script
```

## Setup Instructions

### 1. Update Database

Run the migration script to update your database:

```sql
SOURCE database/migrate_users_table.sql;
```

Or import the updated `database/schema.sql` for a fresh installation.

### 2. Configure Google OAuth (Optional)

Follow the instructions in `GOOGLE_OAUTH_SETUP.md` to set up Google login.

### 3. Test the System

1. Navigate to `/register.php` to create a new account
2. Login at `/login.php`
3. View your profile at `/profile.php`
4. Test Google login (after configuration)

## Usage Examples

### Check if User is Logged In

```php
if (is_user_logged_in()) {
    // User is logged in
    $user = get_current_user($conn);
    echo "Welcome, " . $user['username'];
}
```

### Protect a Page (Require Login)

```php
if (!is_user_logged_in()) {
    redirect(SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}
```

### Register a New User

```php
$result = register_user($conn, $username, $email, $password, $full_name);
if ($result['success']) {
    // Registration successful
} else {
    echo $result['message'];
}
```

### Login a User

```php
$result = login_user($conn, $username_or_email, $password);
if ($result['success']) {
    // Login successful
    redirect(SITE_URL . '/profile.php');
} else {
    echo $result['message'];
}
```

### Logout a User

```php
logout_user();
redirect(SITE_URL . '/login.php?logout=success');
```

## Navigation Updates

The header navigation now includes:

**For Guest Users:**
- Login link
- Register link

**For Logged-in Users:**
- Username dropdown with:
  - My Profile
  - Logout

## Styling

All authentication pages use:
- Bootstrap 5 for responsive design
- Font Awesome icons
- Custom styling matching the site's brand colors (Gold/Black)
- Modern card-based layouts
- Smooth animations and transitions

## Security Best Practices

1. **Passwords**: Hashed with bcrypt (via `password_hash()`)
2. **SQL Injection**: Prevented with prepared statements
3. **XSS**: Input sanitization and output escaping
4. **CSRF**: State token validation for OAuth
5. **Session Security**: Proper session management
6. **Email Validation**: Server-side validation
7. **Password Requirements**: Minimum 6 characters

## Future Enhancements

Consider adding:
1. Email verification for new accounts
2. Password reset functionality
3. Two-factor authentication (2FA)
4. Social login with Facebook, Twitter, etc.
5. User roles and permissions
6. Account suspension/ban functionality
7. Login attempt rate limiting
8. Activity logging

## Troubleshooting

### Users can't login
- Check database connection
- Verify password hashing is working
- Check session configuration

### Google login not working
- Verify Google OAuth credentials
- Check redirect URI configuration
- Ensure HTTPS in production
- Check error logs

### Session issues
- Verify `session_start()` is called
- Check PHP session configuration
- Clear browser cookies

## Support

For issues or questions:
1. Check the error messages in the browser
2. Review PHP error logs
3. Verify database structure matches schema
4. Test with a fresh account

## License

This user authentication system is part of the LankaBuzz gossip site project.
