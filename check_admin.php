<?php
/**
 * Admin Login Diagnostic Tool
 * This script checks if admin users exist and tests password verification
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<html><head><title>Admin Login Diagnostic</title>";
echo "<style>
body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
.box { background: white; padding: 20px; margin: 20px 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.success { color: #28a745; }
.error { color: #dc3545; }
.warning { color: #ffc107; }
h1 { color: #333; }
h2 { color: #666; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; }
th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #007bff; color: white; }
code { background: #e9ecef; padding: 2px 6px; border-radius: 3px; }
.btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
.btn:hover { background: #0056b3; }
</style></head><body>";

echo "<h1>🔍 Admin Login Diagnostic Tool</h1>";

// Check database connection
echo "<div class='box'>";
echo "<h2>1. Database Connection</h2>";
if ($conn) {
    echo "<p class='success'>✅ Database connected successfully!</p>";
    echo "<p>Database: <code>" . DB_NAME . "</code></p>";
} else {
    echo "<p class='error'>❌ Database connection failed!</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
    die("</div></body></html>");
}
echo "</div>";

// Check if users table exists
echo "<div class='box'>";
echo "<h2>2. Users Table Check</h2>";
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (mysqli_num_rows($table_check) > 0) {
    echo "<p class='success'>✅ Users table exists!</p>";
} else {
    echo "<p class='error'>❌ Users table does not exist!</p>";
    echo "<p>Please run: <code>SOURCE database/schema.sql;</code></p>";
    die("</div></body></html>");
}
echo "</div>";

// Check for admin users
echo "<div class='box'>";
echo "<h2>3. Admin Users in Database</h2>";
$admin_sql = "SELECT id, username, email, password, full_name, role, status, created_at FROM users WHERE role = 'admin'";
$admin_result = mysqli_query($conn, $admin_sql);

if (mysqli_num_rows($admin_result) > 0) {
    echo "<p class='success'>✅ Found " . mysqli_num_rows($admin_result) . " admin user(s)!</p>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Status</th><th>Password Hash</th></tr>";
    
    while ($admin = mysqli_fetch_assoc($admin_result)) {
        echo "<tr>";
        echo "<td>" . $admin['id'] . "</td>";
        echo "<td><strong>" . htmlspecialchars($admin['username']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($admin['email']) . "</td>";
        echo "<td>" . htmlspecialchars($admin['full_name']) . "</td>";
        echo "<td>" . ($admin['status'] === 'active' ? '<span class="success">Active</span>' : '<span class="error">Suspended</span>') . "</td>";
        echo "<td><code>" . substr($admin['password'], 0, 30) . "...</code></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>❌ No admin users found in database!</p>";
    echo "<p><strong>Solution:</strong> Create an admin user using one of these methods:</p>";
    echo "<ol>";
    echo "<li>Visit: <a href='create_admin.php' class='btn'>Create Admin (PHP)</a></li>";
    echo "<li>Or run SQL: <code>SOURCE database/create_admin_user.sql;</code></li>";
    echo "</ol>";
    die("</div></body></html>");
}
echo "</div>";

// Test password verification
echo "<div class='box'>";
echo "<h2>4. Password Verification Test</h2>";

// Reset result pointer
mysqli_data_seek($admin_result, 0);
$test_admin = mysqli_fetch_assoc($admin_result);

$test_password = 'admin123';
$stored_hash = $test_admin['password'];

echo "<p>Testing password: <code>$test_password</code></p>";
echo "<p>Against username: <code>" . htmlspecialchars($test_admin['username']) . "</code></p>";
echo "<p>Stored hash: <code>" . substr($stored_hash, 0, 50) . "...</code></p>";

if (password_verify($test_password, $stored_hash)) {
    echo "<p class='success'>✅ Password verification WORKS! Password 'admin123' is correct.</p>";
} else {
    echo "<p class='error'>❌ Password verification FAILED!</p>";
    echo "<p class='warning'>⚠️ The stored password hash doesn't match 'admin123'</p>";
    echo "<p><strong>Solution:</strong> Reset the password by running this SQL:</p>";
    echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
    echo "UPDATE users SET password = '$new_hash' WHERE username = '" . $test_admin['username'] . "';";
    echo "</pre>";
}
echo "</div>";

// Check session configuration
echo "<div class='box'>";
echo "<h2>5. Session Configuration</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p class='success'>✅ PHP sessions are working!</p>";
    echo "<p>Session ID: <code>" . session_id() . "</code></p>";
} else {
    echo "<p class='error'>❌ PHP sessions are not active!</p>";
}
echo "</div>";

// Test login simulation
echo "<div class='box'>";
echo "<h2>6. Login Simulation Test</h2>";

$test_username = $test_admin['username'];
$test_password = 'admin123';

echo "<p>Simulating login with:</p>";
echo "<ul>";
echo "<li>Username: <code>$test_username</code></li>";
echo "<li>Password: <code>$test_password</code></li>";
echo "</ul>";

$login_sql = "SELECT * FROM users WHERE username = ? AND role = 'admin' LIMIT 1";
$login_stmt = mysqli_prepare($conn, $login_sql);
mysqli_stmt_bind_param($login_stmt, "s", $test_username);
mysqli_stmt_execute($login_stmt);
$login_result = mysqli_stmt_get_result($login_stmt);
$login_user = mysqli_fetch_assoc($login_result);

if ($login_user) {
    echo "<p class='success'>✅ User found in database!</p>";
    
    if ($login_user['status'] !== 'active') {
        echo "<p class='error'>❌ Account is suspended!</p>";
        echo "<p><strong>Solution:</strong> Activate the account:</p>";
        echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
        echo "UPDATE users SET status = 'active' WHERE username = '$test_username';";
        echo "</pre>";
    } else {
        echo "<p class='success'>✅ Account is active!</p>";
    }
    
    if (password_verify($test_password, $login_user['password'])) {
        echo "<p class='success'>✅ Password matches! Login should work!</p>";
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; border-left: 4px solid #28a745; margin-top: 20px;'>";
        echo "<h3 style='margin-top: 0; color: #155724;'>✅ All Checks Passed!</h3>";
        echo "<p style='color: #155724;'>Your admin login should work now. Try logging in with:</p>";
        echo "<ul style='color: #155724;'>";
        echo "<li><strong>Username:</strong> <code>$test_username</code></li>";
        echo "<li><strong>Password:</strong> <code>$test_password</code></li>";
        echo "</ul>";
        echo "<a href='admin/login.php' class='btn'>Go to Admin Login</a>";
        echo "</div>";
    } else {
        echo "<p class='error'>❌ Password does NOT match!</p>";
        echo "<p class='warning'>⚠️ The password in database is different from 'admin123'</p>";
        echo "<p><strong>Solution:</strong> Reset password to 'admin123':</p>";
        echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto;'>";
        $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
        echo "UPDATE users SET password = '$new_hash' WHERE username = '$test_username';";
        echo "</pre>";
        echo "<p>Or use the <a href='admin/manage_admins.php'>Manage Admins</a> page to reset the password (after logging in with another admin).</p>";
    }
} else {
    echo "<p class='error'>❌ User not found in database!</p>";
    echo "<p>The query returned no results. This shouldn't happen if step 3 passed.</p>";
}
echo "</div>";

// Summary and recommendations
echo "<div class='box'>";
echo "<h2>7. Summary & Next Steps</h2>";

$all_good = true;

// Check all conditions
mysqli_data_seek($admin_result, 0);
$check_admin = mysqli_fetch_assoc($admin_result);

if (!$check_admin) {
    echo "<p class='error'>❌ No admin user exists</p>";
    $all_good = false;
}

if ($check_admin && $check_admin['status'] !== 'active') {
    echo "<p class='error'>❌ Admin account is suspended</p>";
    $all_good = false;
}

if ($check_admin && !password_verify('admin123', $check_admin['password'])) {
    echo "<p class='error'>❌ Password doesn't match 'admin123'</p>";
    $all_good = false;
}

if ($all_good) {
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; border-left: 4px solid #28a745;'>";
    echo "<h3 style='margin-top: 0; color: #155724;'>🎉 Everything is Working!</h3>";
    echo "<p style='color: #155724;'>Your admin login is properly configured. You can now:</p>";
    echo "<ol style='color: #155724;'>";
    echo "<li>Go to the <a href='admin/login.php'>Admin Login Page</a></li>";
    echo "<li>Login with username: <code>" . $check_admin['username'] . "</code></li>";
    echo "<li>Use password: <code>admin123</code></li>";
    echo "</ol>";
    echo "<a href='admin/login.php' class='btn' style='background: #28a745;'>Login to Admin Panel →</a>";
    echo "</div>";
} else {
    echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px; border-left: 4px solid #ffc107;'>";
    echo "<h3 style='margin-top: 0; color: #856404;'>⚠️ Issues Found</h3>";
    echo "<p style='color: #856404;'>Please fix the issues mentioned above, then try logging in again.</p>";
    echo "</div>";
}

echo "</div>";

echo "<div class='box' style='text-align: center; background: #e9ecef;'>";
echo "<p><strong>⚠️ Security Note:</strong> Delete this file (<code>check_admin.php</code>) after fixing the login issue!</p>";
echo "</div>";

echo "</body></html>";

mysqli_close($conn);
?>
