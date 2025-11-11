<?php
/**
 * Admin User Creation Script
 * Run this file once to create an admin user
 * Then delete this file for security
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

// Admin credentials
$username = 'admin';
$email = 'admin@gossipsite.com';
$password = 'admin123'; // Change this to your desired password
$full_name = 'Administrator';

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "ss", $username, $email);
mysqli_stmt_execute($check_stmt);
$result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($result) > 0) {
    echo "<h2 style='color: orange;'>⚠️ Admin user already exists!</h2>";
    echo "<p>If you forgot your password, you can reset it in the database.</p>";
    echo "<hr>";
    echo "<h3>Existing Admin Details:</h3>";
    $existing = mysqli_fetch_assoc($result);
    echo "<p><strong>User ID:</strong> " . $existing['id'] . "</p>";
    echo "<p><strong>Username:</strong> admin</p>";
    echo "<p><strong>Email:</strong> admin@gossipsite.com</p>";
    echo "<hr>";
    echo "<h3>To Reset Password:</h3>";
    echo "<p>Run this SQL query:</p>";
    echo "<pre style='background: #f5f5f5; padding: 15px; border-radius: 5px;'>";
    echo "UPDATE users SET password = '" . $password_hash . "' WHERE username = 'admin';";
    echo "</pre>";
} else {
    // Create admin user
    $insert_sql = "INSERT INTO users (username, email, password, full_name, role, status, email_verified) 
                   VALUES (?, ?, ?, ?, 'admin', 'active', TRUE)";
    $insert_stmt = mysqli_prepare($conn, $insert_sql);
    mysqli_stmt_bind_param($insert_stmt, "ssss", $username, $email, $password_hash, $full_name);
    
    if (mysqli_stmt_execute($insert_stmt)) {
        echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 30px; background: #f9f9f9; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);'>";
        echo "<h1 style='color: #28a745; text-align: center;'>✅ Admin User Created Successfully!</h1>";
        echo "<hr style='border: 1px solid #ddd;'>";
        echo "<h2>Login Credentials:</h2>";
        echo "<div style='background: white; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
        echo "<p><strong>Username:</strong> <code style='background: #e9ecef; padding: 5px 10px; border-radius: 3px;'>$username</code></p>";
        echo "<p><strong>Password:</strong> <code style='background: #e9ecef; padding: 5px 10px; border-radius: 3px;'>$password</code></p>";
        echo "<p><strong>Email:</strong> <code style='background: #e9ecef; padding: 5px 10px; border-radius: 3px;'>$email</code></p>";
        echo "</div>";
        echo "<hr style='border: 1px solid #ddd;'>";
        echo "<h2>Next Steps:</h2>";
        echo "<ol style='line-height: 2;'>";
        echo "<li>Go to <a href='admin/login.php' style='color: #007bff;'>Admin Login Page</a></li>";
        echo "<li>Login with the credentials above</li>";
        echo "<li><strong style='color: red;'>DELETE THIS FILE (create_admin.php) for security!</strong></li>";
        echo "</ol>";
        echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107; margin-top: 20px;'>";
        echo "<strong>⚠️ Security Warning:</strong> Please delete this file after creating your admin account!";
        echo "</div>";
        echo "</div>";
    } else {
        echo "<h2 style='color: red;'>❌ Error creating admin user!</h2>";
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
        echo "<hr>";
        echo "<h3>Troubleshooting:</h3>";
        echo "<ul>";
        echo "<li>Make sure the database exists</li>";
        echo "<li>Check database connection settings in includes/config.php</li>";
        echo "<li>Verify the users table exists</li>";
        echo "</ul>";
    }
}

echo "<hr>";
echo "<div style='text-align: center; margin-top: 30px;'>";
echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px;'>← Back to Website</a> ";
echo "<a href='admin/login.php' style='display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Go to Admin Login →</a>";
echo "</div>";

mysqli_close($conn);
?>
