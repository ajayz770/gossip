<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_user_logged_in()) {
    redirect(SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

$page_title = "My Profile";
$current_user = get_logged_in_user($conn);
$success_message = '';
$error_message = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format!";
    } else {
        // Check if email is already taken by another user
        $check_sql = "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "si", $email, $current_user['id']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
            $error_message = "This email is already in use!";
        } else {
            // Update profile
            $update_sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "ssi", $full_name, $email, $current_user['id']);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $success_message = "Profile updated successfully!";
                $_SESSION['email'] = $email;
                $current_user = get_logged_in_user($conn);
            } else {
                $error_message = "Failed to update profile!";
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error_message = "All password fields are required!";
    } elseif (strlen($new_password) < 6) {
        $error_message = "New password must be at least 6 characters!";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "New passwords do not match!";
    } else {
        // Verify current password
        $verify_sql = "SELECT password FROM users WHERE id = ? LIMIT 1";
        $verify_stmt = mysqli_prepare($conn, $verify_sql);
        mysqli_stmt_bind_param($verify_stmt, "i", $current_user['id']);
        mysqli_stmt_execute($verify_stmt);
        $verify_result = mysqli_stmt_get_result($verify_stmt);
        $user_data = mysqli_fetch_assoc($verify_result);
        
        if ($user_data && password_verify($current_password, $user_data['password'])) {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET password = ? WHERE id = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);
            mysqli_stmt_bind_param($update_stmt, "si", $hashed_password, $current_user['id']);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $success_message = "Password changed successfully!";
            } else {
                $error_message = "Failed to change password!";
            }
        } else {
            $error_message = "Current password is incorrect!";
        }
    }
}

include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        <?php if ($current_user['profile_picture']): ?>
                            <img src="<?php echo htmlspecialchars($current_user['profile_picture']); ?>" 
                                 alt="Profile Picture" class="rounded-circle" width="100" height="100">
                        <?php else: ?>
                            <div class="avatar-placeholder">
                                <i class="fas fa-user-circle fa-5x text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h5 class="mb-1"><?php echo htmlspecialchars($current_user['username']); ?></h5>
                    <p class="text-muted mb-3">
                        <small><?php echo htmlspecialchars($current_user['email']); ?></small>
                    </p>
                    <?php if ($current_user['oauth_provider'] === 'google'): ?>
                        <span class="badge bg-danger mb-3">
                            <i class="fab fa-google"></i> Google Account
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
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

            <!-- Profile Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-dark">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" 
                                       value="<?php echo htmlspecialchars($current_user['username']); ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($current_user['email']); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo htmlspecialchars($current_user['full_name'] ?? ''); ?>">
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Profile
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password (only for local accounts) -->
            <?php if ($current_user['oauth_provider'] === 'local'): ?>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-lock"></i> Change Password</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" 
                                   name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" 
                                   name="new_password" required minlength="6">
                            <small class="text-muted">At least 6 characters</small>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" 
                                   name="confirm_password" required minlength="6">
                        </div>
                        <button type="submit" name="change_password" class="btn btn-warning">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- Account Information -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Account Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Account Type:</strong>
                            <p class="mb-0">
                                <?php if ($current_user['oauth_provider'] === 'google'): ?>
                                    <span class="badge bg-danger">Google OAuth</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">Local Account</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Member Since:</strong>
                            <p class="mb-0"><?php echo format_date($current_user['created_at']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary {
    background-color: <?php echo PRIMARY_COLOR; ?> !important;
}

.btn-primary {
    background-color: <?php echo PRIMARY_COLOR; ?>;
    border-color: <?php echo PRIMARY_COLOR; ?>;
    color: <?php echo SECONDARY_COLOR; ?>;
}

.btn-primary:hover {
    background-color: #e6c200;
    border-color: #e6c200;
    color: <?php echo SECONDARY_COLOR; ?>;
}

.card-header {
    font-weight: 600;
}

.avatar-placeholder {
    width: 100px;
    height: 100px;
    margin: 0 auto;
}
</style>

<?php include 'includes/footer.php'; ?>
