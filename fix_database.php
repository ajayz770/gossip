<?php
/**
 * Database Fix and Verification Script
 * This will check and fix your database structure
 * DELETE THIS FILE after use!
 */

require_once 'includes/config.php';
require_once 'includes/db_connect.php';

echo "<h2>Database Fix Script</h2>";
echo "<p><strong>⚠️ DELETE THIS FILE AFTER USE!</strong></p>";
echo "<hr>";

// Check database connection
if (!$conn) {
    die("<p style='color:red;'>✗ Database connection failed: " . mysqli_connect_error() . "</p>");
}

echo "<p style='color:green;'>✓ Database connected successfully!</p>";
echo "<p>Database: <strong>" . DB_NAME . "</strong></p>";
echo "<hr>";

// Check if posts table exists
echo "<h3>Checking Posts Table...</h3>";
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'posts'");

if (mysqli_num_rows($check_table) == 0) {
    echo "<p style='color:red;'>✗ Posts table does NOT exist!</p>";
    echo "<p><strong>Action Required:</strong> Import the database schema.</p>";
    echo "<ol>";
    echo "<li>Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
    echo "<li>Select database: <code>gossip_db</code> (create it if it doesn't exist)</li>";
    echo "<li>Click 'Import' tab</li>";
    echo "<li>Choose file: <code>database/schema.sql</code></li>";
    echo "<li>Click 'Go'</li>";
    echo "<li>Refresh this page</li>";
    echo "</ol>";
} else {
    echo "<p style='color:green;'>✓ Posts table exists!</p>";
    
    // Check posts table structure
    echo "<h4>Checking Posts Table Columns...</h4>";
    $columns_result = mysqli_query($conn, "DESCRIBE posts");
    $columns = [];
    
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
    echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    
    while ($col = mysqli_fetch_assoc($columns_result)) {
        $columns[] = $col['Field'];
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check for required columns
    $required_columns = ['id', 'title', 'slug', 'category', 'content', 'image', 'status', 'views', 'meta_description', 'meta_keywords', 'created_at', 'updated_at'];
    
    echo "<h4>Column Verification:</h4>";
    $missing_columns = [];
    foreach ($required_columns as $req_col) {
        $exists = in_array($req_col, $columns);
        echo "- <strong>$req_col</strong>: " . ($exists ? '<span style="color:green">✓ EXISTS</span>' : '<span style="color:red">✗ MISSING</span>') . "<br>";
        if (!$exists) {
            $missing_columns[] = $req_col;
        }
    }
    
    // If any columns are missing, offer to fix them
    if (count($missing_columns) > 0) {
        echo "<hr>";
        echo "<h3 style='color:red;'>⚠️ MISSING COLUMNS DETECTED!</h3>";
        echo "<p>The following columns are missing: <strong>" . implode(', ', $missing_columns) . "</strong></p>";
        
        if (isset($_POST['fix_columns'])) {
            echo "<h4>Fixing Missing Columns...</h4>";
            $success_count = 0;
            $error_count = 0;
            
            // Add missing columns one by one
            foreach ($missing_columns as $col) {
                echo "<p>Adding column: <strong>$col</strong>...</p>";
                
                $alter_sql = "";
                switch($col) {
                    case 'slug':
                        $alter_sql = "ALTER TABLE posts ADD COLUMN slug VARCHAR(255) UNIQUE AFTER title";
                        break;
                    case 'views':
                        $alter_sql = "ALTER TABLE posts ADD COLUMN views INT DEFAULT 0 AFTER status";
                        break;
                    case 'meta_description':
                        $alter_sql = "ALTER TABLE posts ADD COLUMN meta_description VARCHAR(160) AFTER views";
                        break;
                    case 'meta_keywords':
                        $alter_sql = "ALTER TABLE posts ADD COLUMN meta_keywords VARCHAR(255) AFTER meta_description";
                        break;
                    case 'updated_at':
                        $alter_sql = "ALTER TABLE posts ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at";
                        break;
                }
                
                if (!empty($alter_sql)) {
                    if (mysqli_query($conn, $alter_sql)) {
                        echo "<p style='color:green;'>✓ Added $col successfully!</p>";
                        $success_count++;
                    } else {
                        echo "<p style='color:red;'>✗ Error adding $col: " . mysqli_error($conn) . "</p>";
                        $error_count++;
                    }
                }
            }
            
            // Generate slugs for existing posts if slug was added
            if (in_array('slug', $missing_columns) && $success_count > 0) {
                echo "<p>Generating slugs for existing posts...</p>";
                $posts = mysqli_query($conn, "SELECT id, title FROM posts");
                while ($post = mysqli_fetch_assoc($posts)) {
                    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $post['title'])));
                    $slug = $slug . '-' . $post['id']; // Add ID to ensure uniqueness
                    $update_slug = "UPDATE posts SET slug = ? WHERE id = ?";
                    $stmt = mysqli_prepare($conn, $update_slug);
                    mysqli_stmt_bind_param($stmt, "si", $slug, $post['id']);
                    mysqli_stmt_execute($stmt);
                }
                echo "<p style='color:green;'>✓ Generated slugs for existing posts!</p>";
            }
            
            echo "<hr>";
            echo "<h3 style='color:green;'>✓ Fix Complete!</h3>";
            echo "<p>Successfully added: <strong>$success_count</strong> columns</p>";
            if ($error_count > 0) {
                echo "<p style='color:red;'>Errors: <strong>$error_count</strong></p>";
            }
            echo "<p><a href='index.php' style='background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;'>Go to Homepage</a></p>";
        } else {
            echo "<form method='POST'>";
            echo "<button type='submit' name='fix_columns' style='background:green;color:white;padding:15px 30px;font-size:16px;cursor:pointer;border:none;border-radius:5px;'>Fix All Missing Columns Now</button>";
            echo "</form>";
            echo "<p><em>Or manually re-import the database schema from <code>database/schema.sql</code></em></p>";
        }
    } else {
        echo "<hr>";
        echo "<h3 style='color:green;'>✓ All Required Columns Present!</h3>";
        echo "<p>Your posts table structure is correct.</p>";
        
        // Count posts
        $count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM posts");
        $count = mysqli_fetch_assoc($count_result)['total'];
        echo "<p>Total posts in database: <strong>$count</strong></p>";
        
        if ($count == 0) {
            echo "<p style='color:orange;'>⚠️ No posts found. You may want to add some sample posts.</p>";
        }
    }
}

echo "<hr>";

// Check all tables
echo "<h3>All Database Tables:</h3>";
$tables = ['users', 'posts', 'submissions', 'polls', 'poll_votes', 'trending', 'ads', 'comments', 'newsletter'];

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
echo "<tr><th>Table</th><th>Status</th><th>Row Count</th></tr>";

foreach ($tables as $table) {
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    $exists = mysqli_num_rows($check) > 0;
    
    echo "<tr>";
    echo "<td><strong>$table</strong></td>";
    
    if ($exists) {
        $count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
        $count = mysqli_fetch_assoc($count_result)['total'];
        echo "<td style='color:green;'>✓ Exists</td>";
        echo "<td>$count rows</td>";
    } else {
        echo "<td style='color:red;'>✗ Missing</td>";
        echo "<td>-</td>";
    }
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If tables are missing: Import <code>database/schema.sql</code> in phpMyAdmin</li>";
echo "<li>If slug column was added: <a href='index.php'><strong>Go to Homepage</strong></a></li>";
echo "<li>If everything looks good: <a href='admin/login.php'><strong>Go to Admin Login</strong></a></li>";
echo "<li><strong>DELETE THIS FILE (fix_database.php) after fixing!</strong></li>";
echo "</ol>";

mysqli_close($conn);
?>

<style>
    body { 
        font-family: Arial, sans-serif; 
        padding: 20px; 
        max-width: 900px; 
        margin: 0 auto;
        background: #f5f5f5;
    }
    h2, h3, h4 { color: #333; }
    code { 
        background: #fff3cd; 
        padding: 2px 6px; 
        border-radius: 3px;
        color: #856404;
    }
    table { 
        background: white; 
        width: 100%; 
        margin: 15px 0;
    }
    th { 
        background: #333; 
        color: white; 
        text-align: left;
    }
    hr { 
        margin: 30px 0; 
        border: none;
        border-top: 2px solid #ddd;
    }
    a {
        color: #007bff;
        text-decoration: none;
    }
    a:hover {
        text-decoration: underline;
    }
</style>
