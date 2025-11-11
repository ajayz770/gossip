<?php
/**
 * Quick Fix for Admin Login
 * This script will create/fix the admin user
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<html><head><title>Fix Admin Login</title>";
echo "<style>
body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
.success { color: #28a745; }
.error { color: #dc3545; }
h1 { color: #333; text-align: center; }
.btn { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
.btn:hover { background: #0056b3; }
.btn-success { background: #28a745; }
.btn-success:hover { background: #218838; }
code { background: #e9ecef; padding: 3px 8px; border-radius: 3px; }
</style></head><body>";

echo "<div class='box'>";
echo "<h1>🔧 Fix Admin Login</h1>";

// Admin credentials
$username = 'admin';
$email = 'admin@gossipsite.com';
$password = 'admin123';
$full_name = 'Administrator';

// Generate password hash
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Check if admin exists
$check_sql = "SELECT id, username, status FROM users WHERE username = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "s", $username);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {
    // Admin exists - update it
    $existing = mysqli_fetch_assoc($result);
    
    echo "<h2>Admin User Found</h2>";
    echo "<p>Updating existing admin user...</p>";
    
    $update_sql = "UPDATE users SET 
                   email = ?, 
                   password = ?, 
                   full_name = ?, 
                   role = 'admin', 
                   status = 'active', 
                   email_verified = TRUE 
                   WHERE username = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "ssss", $email, $password_hash, $full_name, $username);
    
    if (mysqli_stmt_execute($update_stmt)) {
        echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; border-left: 4px solid #28a745; margin: 20px 0;'>";
        echo "<h2 class='success' style='margin-top: 0;'>✅ Admin User Updated Successfully!</h2>";
        echo "<p>The admin account has been reset and is ready to use.</p>";
        echo "</div>";
    } else {
        echo "<p class='error'>❌ Error updating admin: " . mysqli_error($conn) . "</p>";
    }
} else {
    // Admin doesn't exist - create it
    echo "<h2>Creating New Admin User</h2>";
    
    $insert_sql = "INSERT INTO users (username, email, password, full_name, role, status, email_verified) 
                   VALUES (?, ?, ?, ?, 'admin', 'active', TRUE)";
    $insert_stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $password_hash, $full_name);
    
    if (mysqli_stmt_execute($insert_stmt)) {
        echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; border-left: 4px solid #28a745; margin: 20px 0;'>";
        echo "<h2 class='success' style='margin-top: 0;'>✅ Admin User Created Successfully!</h2>";
        echo "<p>A new admin account has been created.</p>";
        echo "</div>";
    } else {
        echo "<p class='error'>❌ Error creating admin: " . mysqli_error($conn) . "</p>";
    }
}

// Display credentials
echo "<div style='background: #fff; padding: 20px; border: 2px solid #007bff; border-radius: 5px; margin: 20px 0;'>";
echo "<h2 style='color: #007bff; margin-top: 0;'>🔑 Login Credentials</h2>";
echo "<table style='width: 100%;'>";
echo "<tr><td><strong>Username:</strong></td><td><code>$username</code></td></tr>";
echo "<tr><td><strong>Password:</strong></td><td><code>$password</code></td></tr>";
echo "<tr><td><strong>Email:</strong></td><td><code>$email</code></td></tr>";
echo "<tr><td><strong>Status:</strong></td><td><span class='success'>Active</span></td></tr>";
echo "<tr><td><strong>Role:</strong></td><td>Admin</td></tr>";
echo "</table>";
echo "</div>";

// Verify the fix worked
echo "<h2>Verification</h2>";
$verify_sql = "SELECT * FROM users WHERE username = ? AND role = 'admin' LIMIT 1";
$verify_stmt = mysqli_prepare($conn, $verify_sql);
mysqli_stmt_bind_param($verify_stmt, "s", $username);
mysqli_stmt_execute($verify_stmt);
$verify_result = mysqli_stmt_get_result($verify_stmt);
$verify_user = mysqli_fetch_assoc($verify_result);

if ($verify_user && password_verify($password, $verify_user['password'])) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<p class='success' style='margin: 0;'><strong>✅ Verification Passed!</strong> Login should work now.</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<p class='error' style='margin: 0;'><strong>❌ Verification Failed!</strong> There may still be an issue.</p>";
    echo "</div>";
}

// Next steps
echo "<div style='background: #e7f3ff; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h2 style='color: #004085; margin-top: 0;'>📋 Next Steps</h2>";
echo "<ol style='color: #004085;'>";
echo "<li>Go to the admin login page</li>";
echo "<li>Enter the credentials shown above</li>";
echo "<li>Click 'Login to Dashboard'</li>";
echo "<li><strong>Delete this file (fix_admin_login.php) for security!</strong></li>";
echo "</ol>";
echo "</div>";

echo "<div style='text-align: center; margin-top: 30px;'>";
echo "<a href='admin/login.php' class='btn btn-success'>Go to Admin Login →</a>";
echo "<a href='check_admin.php' class='btn'>Run Diagnostic Tool</a>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; margin-top: 30px; text-align: center;'>";
echo "<strong>⚠️ Security Warning:</strong> Delete <code>fix_admin_login.php</code> and <code>check_admin.php</code> after fixing the issue!";
echo "</div>";

echo "</div>";
echo "</body></html>";

mysqli_close($conn);
?>
