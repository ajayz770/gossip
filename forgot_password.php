<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

$page_title = "Forgot Password";
$success_message = '';
$error_message = '';

// Note: This is a placeholder. For a production system, you would need to:
// 1. Generate a unique reset token
// 2. Store it in the database with an expiration time
// 3. Send an email with a reset link
// 4. Create a reset password page that validates the token

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    
    if (empty($email)) {
        $error_message = "Email is required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } else {
        // Check if email exists
        $check_sql = "SELECT id FROM users WHERE email = ? AND oauth_provider = 'local' LIMIT 1";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        // Always show success message for security (don't reveal if email exists)
        $success_message = "If an account exists with this email, you will receive password reset instructions.";
        
        // TODO: Implement email sending functionality
        // For now, this is just a placeholder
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
                        <i class="fas fa-key fa-3x text-warning mb-3"></i>
                        <h2 class="fw-bold">Forgot Password?</h2>
                        <p class="text-muted">Enter your email to reset your password</p>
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

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Note:</strong> This is a placeholder page. Email functionality needs to be configured.
                        Please contact the administrator for password reset assistance.
                    </div>

                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       required placeholder="Enter your email">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 py-2 mb-3">
                            <i class="fas fa-paper-plane"></i> Send Reset Instructions
                        </button>

                        <div class="text-center">
                            <p class="text-muted mb-0">
                                Remember your password? 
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

.btn-warning {
    font-weight: 600;
}
</style>

<?php include 'includes/footer.php'; ?>
