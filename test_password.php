<?php
/**
 * Password Testing and Reset Script
 * Use this to verify or reset the admin password
 * DELETE THIS FILE after use!
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<h2>Password Testing Script</h2>";
echo "<p><strong>⚠️ DELETE THIS FILE AFTER USE!</strong></p>";
echo "<p><a href='fix_database.php' style='background:#007bff;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;'>🔧 Fix Database Issues</a></p>";
echo "<hr>";

// Test password hash
$test_password = 'admin123';
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "<h3>1. Testing Default Password Hash</h3>";
echo "Password: <code>admin123</code><br>";
echo "Hash: <code>$hash</code><br>";
echo "Verification: " . (password_verify($test_password, $hash) ? '<span style="color:green">✓ VALID</span>' : '<span style="color:red">✗ INVALID</span>') . "<br>";
echo "<hr>";

// Check if admin user exists
echo "<h3>2. Checking Admin User in Database</h3>";
$check_sql = "SELECT id, username, email, role FROM users WHERE username = 'admin'";
$result = mysqli_query($conn, $check_sql);

if ($result && mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
    echo "<span style='color:green'>✓ Admin user found!</span><br>";
    echo "ID: " . $admin['id'] . "<br>";
    echo "Username: " . $admin['username'] . "<br>";
    echo "Email: " . $admin['email'] . "<br>";
    echo "Role: " . $admin['role'] . "<br>";
} else {
    echo "<span style='color:red'>✗ Admin user NOT found in database!</span><br>";
    echo "<p>You need to import the database schema first.</p>";
}
echo "<hr>";

// Generate new password hash
echo "<h3>3. Generate New Password Hash</h3>";
echo "<form method='POST'>";
echo "New Password: <input type='text' name='new_password' value='admin123' required>";
echo " <button type='submit' name='generate'>Generate Hash</button>";
echo "</form>";

if (isset($_POST['generate'])) {
    $new_password = $_POST['new_password'];
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    echo "<p>Password: <code>$new_password</code></p>";
    echo "<p>New Hash: <code>$new_hash</code></p>";
    echo "<p>Copy this hash and use it in the database or the reset form below.</p>";
}
echo "<hr>";

// Reset admin password
echo "<h3>4. Reset Admin Password</h3>";
echo "<form method='POST'>";
echo "Username: <input type='text' name='reset_username' value='admin' required><br><br>";
echo "New Password: <input type='text' name='reset_password' value='admin123' required><br><br>";
echo "<button type='submit' name='reset' style='background:red;color:white;padding:10px;'>Reset Password</button>";
echo "</form>";

if (isset($_POST['reset'])) {
    $reset_username = mysqli_real_escape_string($conn, $_POST['reset_username']);
    $reset_password = $_POST['reset_password'];
    $reset_hash = password_hash($reset_password, PASSWORD_DEFAULT);
    
    $update_sql = "UPDATE users SET password = ? WHERE username = ?";
    $stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($stmt, "ss", $reset_hash, $reset_username);
    
    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<p style='color:green;font-weight:bold;'>✓ Password reset successfully!</p>";
            echo "<p>Username: <code>$reset_username</code></p>";
            echo "<p>New Password: <code>$reset_password</code></p>";
            echo "<p><a href='admin/login.php'>Go to Admin Login</a></p>";
        } else {
            echo "<p style='color:orange;'>No user found with username: $reset_username</p>";
        }
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
echo "<hr>";

// Database connection test
echo "<h3>5. Database Connection Status</h3>";
if ($conn) {
    echo "<span style='color:green'>✓ Database connected successfully!</span><br>";
    echo "Host: " . DB_HOST . "<br>";
    echo "Database: " . DB_NAME . "<br>";
    
    // Check if tables exist
    $tables = ['users', 'posts', 'submissions', 'polls', 'trending', 'ads', 'newsletter'];
    echo "<br><strong>Tables:</strong><br>";
    foreach ($tables as $table) {
        $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
        $exists = mysqli_num_rows($check) > 0;
        echo "- $table: " . ($exists ? '<span style="color:green">✓</span>' : '<span style="color:red">✗</span>') . "<br>";
    }
} else {
    echo "<span style='color:red'>✗ Database connection failed!</span><br>";
    echo "Error: " . mysqli_connect_error();
}

mysqli_close($conn);
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; max-width: 800px; margin: 0 auto; }
    code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
    input { padding: 8px; margin: 5px 0; width: 300px; }
    button { padding: 10px 20px; cursor: pointer; }
    hr { margin: 20px 0; }
</style>
