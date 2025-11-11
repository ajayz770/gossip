<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (is_user_logged_in()) {
    redirect(SITE_URL . '/profile.php');
}

$page_title = "Register";
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitize_input($_POST['full_name']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } elseif (strlen($username) < 3 || strlen($username) > 20) {
        $error_message = "Username must be between 3 and 20 characters!";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } else {
        $result = register_user($conn, $username, $email, $password, $full_name);
        
        if ($result['success']) {
            $success_message = "Registration successful! You can now login.";
            // Auto login after registration
            $login_result = login_user($conn, $username, $password);
            if ($login_result['success']) {
                redirect(SITE_URL . '/profile.php');
            }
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
                        <h2 class="fw-bold">Create Account</h2>
                        <p class="text-muted">Join <?php echo SITE_NAME; ?> today!</p>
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
                            <label for="username" class="form-label">Username *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                       required minlength="3" maxlength="20">
                            </div>
                            <small class="text-muted">3-20 characters, letters and numbers only</small>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" class="form-control" id="full_name" name="full_name" 
                                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" 
                                       required minlength="6">
                            </div>
                            <small class="text-muted">At least 6 characters</small>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm Password *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                       required minlength="6">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>

                        <div class="text-center mb-3">
                            <span class="text-muted">OR</span>
                        </div>

                        <a href="<?php echo SITE_URL; ?>/google_login.php" class="btn btn-outline-danger w-100 py-2 mb-3">
                            <i class="fab fa-google"></i> Sign up with Google
                        </a>

                        <div class="text-center">
                            <p class="text-muted mb-0">
                                Already have an account? 
                                <a href="<?php echo SITE_URL; ?>/login.php" class="text-decoration-none fw-bold">Login here</a>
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
</style>

<?php include 'includes/footer.php'; ?>
