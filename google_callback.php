<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/google_config.php';
require_once 'includes/functions.php';

$error_message = '';

// Check for errors
if (isset($_GET['error'])) {
    $error_message = "Google login was cancelled or failed.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

// Verify state token
if (!isset($_GET['state']) || !isset($_SESSION['google_oauth_state']) || $_GET['state'] !== $_SESSION['google_oauth_state']) {
    $error_message = "Invalid state token. Please try again.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

// Get authorization code
if (!isset($_GET['code'])) {
    $error_message = "Authorization code not received.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

$code = $_GET['code'];

// Exchange authorization code for access token
$token_params = [
    'code' => $code,
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$token_response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    $error_message = "Failed to obtain access token from Google.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

$token_data = json_decode($token_response, true);

if (!isset($token_data['access_token'])) {
    $error_message = "Access token not found in response.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

$access_token = $token_data['access_token'];

// Get user information from Google
$ch = curl_init(GOOGLE_USERINFO_URL);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $access_token]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$userinfo_response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    $error_message = "Failed to get user information from Google.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

$userinfo = json_decode($userinfo_response, true);

if (!isset($userinfo['id']) || !isset($userinfo['email'])) {
    $error_message = "Invalid user information received from Google.";
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}

// Extract user data
$google_id = $userinfo['id'];
$email = $userinfo['email'];
$full_name = isset($userinfo['name']) ? $userinfo['name'] : '';
$profile_picture = isset($userinfo['picture']) ? $userinfo['picture'] : '';

// Login or register user
$result = oauth_login($conn, 'google', $google_id, $email, $full_name, $profile_picture);

if ($result['success']) {
    // Clear state token
    unset($_SESSION['google_oauth_state']);
    
    // Redirect to profile
    redirect(SITE_URL . '/profile.php');
} else {
    $error_message = $result['message'];
    redirect(SITE_URL . '/login.php?error=' . urlencode($error_message));
}
?>
