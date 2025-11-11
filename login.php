<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_user_logged_in()) {
    redirect(SITE_URL . '/profile.php');
}

$page_title = "Login";
$error_message = '';
$success_message = '';

// Check for logout message
if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
    $success_message = "You have been logged out successfully!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = sanitize_input($_POST['username_or_email']);
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']);
    
    if (empty($username_or_email) || empty($password)) {
        $error_message = "All fields are required!";
    } else {
        $result = login_user($conn, $username_or_email, $password);
        
        if ($result['success']) {
            // Set remember me cookie if checked
            if ($remember_me) {
                setcookie('remember_user', $result['user']['id'], time() + (86400 * 30), "/"); // 30 days
            }
            
            // Redirect to intended page or profile
            $redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : SITE_URL . '/profile.php';
            redirect($redirect_url);
        } else {
            $error_message = $result['message'];
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Welcome Back!</h2>
                        <p class="text-muted">Login to your <?php echo SITE_NAME; ?> account</p>
                    </div>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username_or_email" class="form-label">Username or Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username_or_email" name="username_or_email" 
                                       value="<?php echo isset($_POST['username_or_email']) ? htmlspecialchars($_POST['username_or_email']) : ''; ?>" 
                                       required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                            <label class="form-check-label" for="remember_me">
                                Remember me for 30 days
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>

                        <div class="text-center mb-3">
                            <span class="text-muted">OR</span>
                        </div>

                        <a href="<?php echo SITE_URL; ?>/google_login.php" class="btn btn-outline-danger w-100 py-2 mb-3">
                            <i class="fab fa-google"></i> Sign in with Google
                        </a>

                        <div class="text-center">
                            <p class="text-muted mb-2">
                                <a href="<?php echo SITE_URL; ?>/forgot_password.php" class="text-decoration-none">
                                    Forgot your password?
                                </a>
                            </p>
                            <p class="text-muted mb-0">
                                Don't have an account? 
                                <a href="<?php echo SITE_URL; ?>/register.php" class="text-decoration-none fw-bold">Register here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 15px;
}

.card-body {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 15px;
}

.input-group-text {
    background-color: <?php echo PRIMARY_COLOR; ?>;
    color: <?php echo SECONDARY_COLOR; ?>;
    border: none;
}

.form-control:focus {
    border-color: <?php echo PRIMARY_COLOR; ?>;
    box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
}

.btn-primary {
    background-color: <?php echo PRIMARY_COLOR; ?>;
    border-color: <?php echo PRIMARY_COLOR; ?>;
    color: <?php echo SECONDARY_COLOR; ?>;
    font-weight: 600;
}

.btn-primary:hover {
    background-color: #e6c200;
    border-color: #e6c200;
    color: <?php echo SECONDARY_COLOR; ?>;
}

.btn-outline-danger {
    border-width: 2px;
}

.form-check-input:checked {
    background-color: <?php echo PRIMARY_COLOR; ?>;
    border-color: <?php echo PRIMARY_COLOR; ?>;
}
</style>

<?php include 'includes/footer.php'; ?>
