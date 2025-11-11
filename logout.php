<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Logout user
logout_user();

// Redirect to login page with success message
redirect(SITE_URL . '/login.php?logout=success');
?>
