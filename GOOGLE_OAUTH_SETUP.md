# Google OAuth Setup Instructions

## Step 1: Create Google OAuth Credentials

1. Go to [Google Cloud Console](https://console.developers.google.com/)
2. Create a new project or select an existing one
3. Enable the Google+ API:
   - Go to "APIs & Services" > "Library"
   - Search for "Google+ API"
   - Click "Enable"

## Step 2: Create OAuth 2.0 Credentials

1. Go to "APIs & Services" > "Credentials"
2. Click "Create Credentials" > "OAuth client ID"
3. Select "Web application"
4. Configure the OAuth consent screen if prompted:
   - Add your application name
   - Add your email
   - Add authorized domains (e.g., localhost for development)
5. Add Authorized JavaScript origins:
   - For local development: `http://localhost`
   - For production: `https://yourdomain.com`
6. Add Authorized redirect URIs:
   - For local development: `http://localhost/gossip1/google_callback.php`
   - For production: `https://yourdomain.com/google_callback.php`
7. Click "Create"
8. Copy your Client ID and Client Secret

## Step 3: Configure Your Application

1. Open `includes/google_config.php`
2. Replace the following values:
   ```php
   define('GOOGLE_CLIENT_ID', 'YOUR_ACTUAL_CLIENT_ID');
   define('GOOGLE_CLIENT_SECRET', 'YOUR_ACTUAL_CLIENT_SECRET');
   ```

## Step 4: Update Database

Run the migration script to update your users table:

```sql
-- Run this in your MySQL database
SOURCE database/migrate_users_table.sql;
```

Or manually run the SQL commands from `database/migrate_users_table.sql`

## Step 5: Test the Integration

1. Navigate to your login page
2. Click "Sign in with Google"
3. Select a Google account
4. Grant permissions
5. You should be redirected back to your profile page

## Troubleshooting

### Error: redirect_uri_mismatch
- Make sure the redirect URI in Google Console exactly matches the one in your application
- Check for trailing slashes and http vs https

### Error: invalid_client
- Verify your Client ID and Client Secret are correct
- Make sure you're using the correct credentials for your environment

### Error: access_denied
- User cancelled the login process
- Check OAuth consent screen configuration

## Security Notes

1. **Never commit your Client Secret to version control**
2. Use environment variables for production
3. Enable HTTPS in production
4. Regularly rotate your Client Secret
5. Monitor OAuth usage in Google Console

## Production Deployment

For production, consider:
1. Using environment variables instead of hardcoded values
2. Enabling HTTPS (required by Google for production)
3. Configuring proper OAuth consent screen
4. Setting up proper error logging
5. Implementing rate limiting

## Additional Resources

- [Google OAuth 2.0 Documentation](https://developers.google.com/identity/protocols/oauth2)
- [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/)
