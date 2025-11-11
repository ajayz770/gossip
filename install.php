<?php
/**
 * Installation Script for LankaBuzz Gossip Website
 * This script helps automate the installation process
 * 
 * IMPORTANT: Delete this file after successful installation!
 */

session_start();

// Check if already installed
if (file_exists('installed.lock')) {
    die('Installation already completed. Delete installed.lock file to reinstall.');
}

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

// Step 1: Check Requirements
if ($step == 1) {
    $requirements = [
        'PHP Version >= 7.4' => version_compare(PHP_VERSION, '7.4.0', '>='),
        'MySQL Extension' => extension_loaded('mysqli'),
        'GD Extension (for images)' => extension_loaded('gd'),
        'JSON Extension' => extension_loaded('json'),
        'Session Support' => function_exists('session_start'),
        'File Upload Support' => ini_get('file_uploads'),
    ];
}

// Step 2: Database Configuration
if ($step == 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'];
    $db_user = $_POST['db_user'];
    $db_pass = $_POST['db_pass'];
    $db_name = $_POST['db_name'];
    
    // Test connection
    $conn = @mysqli_connect($db_host, $db_user, $db_pass);
    
    if (!$conn) {
        $error = 'Could not connect to MySQL: ' . mysqli_connect_error();
    } else {
        // Create database if not exists
        $create_db = "CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        if (mysqli_query($conn, $create_db)) {
            mysqli_select_db($conn, $db_name);
            
            // Import schema
            $schema = file_get_contents('database/schema.sql');
            
            // Remove comments and split by semicolons properly
            $schema = preg_replace('/--.*$/m', '', $schema); // Remove single-line comments
            $schema = preg_replace('/\/\*.*?\*\//s', '', $schema); // Remove multi-line comments
            
            // Split queries more intelligently
            $queries = array_filter(array_map('trim', explode(';', $schema)));
            
            // Execute queries one by one
            foreach ($queries as $query) {
                if (!empty($query) && strlen($query) > 3) {
                    // Skip USE database command as we already selected it
                    if (stripos($query, 'USE ') === 0) {
                        continue;
                    }
                    
                    if (!mysqli_query($conn, $query)) {
                        $error = 'Database import error on query: ' . substr($query, 0, 100) . '... Error: ' . mysqli_error($conn);
                        break;
                    }
                }
            }
            
            if (empty($error)) {
                // Update config file
                $config_content = file_get_contents('includes/db_connect.php');
                $config_content = preg_replace("/define\('DB_HOST', '.*?'\);/", "define('DB_HOST', '$db_host');", $config_content);
                $config_content = preg_replace("/define\('DB_USER', '.*?'\);/", "define('DB_USER', '$db_user');", $config_content);
                $config_content = preg_replace("/define\('DB_PASS', '.*?'\);/", "define('DB_PASS', '$db_pass');", $config_content);
                $config_content = preg_replace("/define\('DB_NAME', '.*?'\);/", "define('DB_NAME', '$db_name');", $config_content);
                
                if (file_put_contents('includes/db_connect.php', $config_content)) {
                    $_SESSION['db_configured'] = true;
                    header('Location: install.php?step=3');
                    exit;
                } else {
                    $error = 'Could not write to config file. Check permissions.';
                }
            }
        } else {
            $error = 'Could not create database: ' . mysqli_error($conn);
        }
        mysqli_close($conn);
    }
}

// Step 3: Site Configuration
if ($step == 3 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = $_POST['site_name'];
    $site_url = $_POST['site_url'];
    $admin_email = $_POST['admin_email'];
    
    $config_content = file_get_contents('includes/config.php');
    $config_content = preg_replace("/define\('SITE_NAME', '.*?'\);/", "define('SITE_NAME', '$site_name');", $config_content);
    $config_content = preg_replace("/define\('SITE_URL', '.*?'\);/", "define('SITE_URL', '$site_url');", $config_content);
    $config_content = preg_replace("/define\('ADMIN_EMAIL', '.*?'\);/", "define('ADMIN_EMAIL', '$admin_email');", $config_content);
    
    if (file_put_contents('includes/config.php', $config_content)) {
        $_SESSION['site_configured'] = true;
        header('Location: install.php?step=4');
        exit;
    } else {
        $error = 'Could not write to config file. Check permissions.';
    }
}

// Step 4: Completion
if ($step == 4) {
    // Create lock file
    file_put_contents('installed.lock', date('Y-m-d H:i:s'));
    $success = 'Installation completed successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - LankaBuzz Gossip Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .install-container {
            max-width: 700px;
            width: 100%;
        }
        .install-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .install-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .install-header h1 {
            color: #FFD700;
            font-weight: 800;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            background: #f0f0f0;
            margin: 0 5px;
            border-radius: 10px;
            font-weight: 600;
        }
        .step.active {
            background: #FFD700;
            color: #000;
        }
        .step.completed {
            background: #28a745;
            color: white;
        }
        .requirement-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .requirement-item:last-child {
            border-bottom: none;
        }
        .badge-pass {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
        }
        .badge-fail {
            background: #dc3545;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <div class="install-container">
        <div class="install-card">
            <div class="install-header">
                <h1>🚀 LankaBuzz Installation</h1>
                <p class="text-muted">Follow the steps to set up your gossip website</p>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step <?php echo $step >= 1 ? 'active' : ''; ?> <?php echo $step > 1 ? 'completed' : ''; ?>">
                    1. Requirements
                </div>
                <div class="step <?php echo $step >= 2 ? 'active' : ''; ?> <?php echo $step > 2 ? 'completed' : ''; ?>">
                    2. Database
                </div>
                <div class="step <?php echo $step >= 3 ? 'active' : ''; ?> <?php echo $step > 3 ? 'completed' : ''; ?>">
                    3. Site Config
                </div>
                <div class="step <?php echo $step >= 4 ? 'active' : ''; ?>">
                    4. Complete
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <strong>Error:</strong> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <strong>Success:</strong> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <!-- Step 1: Requirements Check -->
            <?php if ($step == 1): ?>
                <h4 class="mb-3">System Requirements</h4>
                <div class="requirements-list mb-4">
                    <?php foreach ($requirements as $name => $status): ?>
                        <div class="requirement-item">
                            <span><?php echo $name; ?></span>
                            <span class="<?php echo $status ? 'badge-pass' : 'badge-fail'; ?>">
                                <?php echo $status ? '✓ Pass' : '✗ Fail'; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (in_array(false, $requirements)): ?>
                    <div class="alert alert-warning">
                        Some requirements are not met. Please fix them before continuing.
                    </div>
                <?php else: ?>
                    <a href="install.php?step=2" class="btn btn-primary btn-lg w-100">
                        Continue to Database Setup →
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Step 2: Database Configuration -->
            <?php if ($step == 2): ?>
                <h4 class="mb-3">Database Configuration</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Database Host</label>
                        <input type="text" class="form-control" name="db_host" value="localhost" required>
                        <small class="form-text text-muted">Usually 'localhost'</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Database Username</label>
                        <input type="text" class="form-control" name="db_user" value="root" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Database Password</label>
                        <input type="password" class="form-control" name="db_pass">
                        <small class="form-text text-muted">Leave empty if no password</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Database Name</label>
                        <input type="text" class="form-control" name="db_name" value="gossip_db" required>
                        <small class="form-text text-muted">Will be created if doesn't exist</small>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Configure Database →
                    </button>
                </form>
            <?php endif; ?>

            <!-- Step 3: Site Configuration -->
            <?php if ($step == 3): ?>
                <h4 class="mb-3">Site Configuration</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Site Name</label>
                        <input type="text" class="form-control" name="site_name" value="LankaBuzz" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Site URL</label>
                        <input type="url" class="form-control" name="site_url" 
                               value="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']); ?>" required>
                        <small class="form-text text-muted">No trailing slash</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Admin Email</label>
                        <input type="email" class="form-control" name="admin_email" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Complete Installation →
                    </button>
                </form>
            <?php endif; ?>

            <!-- Step 4: Completion -->
            <?php if ($step == 4): ?>
                <div class="text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle" style="font-size: 80px; color: #28a745;"></i>
                    </div>
                    <h3 class="mb-3">Installation Complete! 🎉</h3>
                    <p class="mb-4">Your gossip website is now ready to use.</p>

                    <div class="alert alert-info text-start">
                        <h5>Default Admin Credentials:</h5>
                        <p class="mb-1"><strong>Username:</strong> admin</p>
                        <p class="mb-0"><strong>Password:</strong> admin123</p>
                    </div>

                    <div class="alert alert-warning text-start">
                        <strong>⚠️ Important Security Steps:</strong>
                        <ol class="mb-0">
                            <li>Delete this install.php file immediately</li>
                            <li>Change the default admin password</li>
                            <li>Set proper folder permissions</li>
                        </ol>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="index.php" class="btn btn-success btn-lg">
                            View Website
                        </a>
                        <a href="admin/login.php" class="btn btn-primary btn-lg">
                            Login to Admin Panel
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <p class="text-center text-white mt-3">
            <small>LankaBuzz Gossip Website v1.0.0</small>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
