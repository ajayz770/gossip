<?php
require_once 'includes/config.php';
require_once 'includes/google_config.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_user_logged_in()) {
    redirect(SITE_URL . '/profile.php');
}

// Generate state token for CSRF protection
$state = bin2hex(random_bytes(16));
$_SESSION['google_oauth_state'] = $state;

// Build Google OAuth URL
$params = [
    'client_id' => GOOGLE_CLIENT_ID,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope' => GOOGLE_SCOPES,
    'state' => $state,
    'access_type' => 'online',
    'prompt' => 'select_account'
];

$auth_url = GOOGLE_AUTH_URL . '?' . http_build_query($params);

// Redirect to Google OAuth
header('Location: ' . $auth_url);
exit();
?>
