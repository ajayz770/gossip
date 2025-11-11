<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$page_title = "Submit Your Gossip";
$meta_description = "Have a hot gossip? Share it with us anonymously and get featured on " . SITE_NAME;

include 'includes/header.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = sanitize_input($_POST['user_name']);
    $email = sanitize_input($_POST['email']);
    $gossip_title = sanitize_input($_POST['gossip_title']);
    $gossip_text = sanitize_input($_POST['gossip_text']);
    
    // Validate inputs
    if (empty($user_name) || empty($email) || empty($gossip_title) || empty($gossip_text)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email address!";
    } else {
        // Handle image upload
        $image_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_name = upload_image($_FILES['image'], 'submission');
            if (!$image_name) {
                $error_message = "Failed to upload image. Please check file size and format.";
            }
        }
        
        if (empty($error_message)) {
            // Insert submission
            $sql = "INSERT INTO submissions (user_name, email, gossip_title, gossip_text, image, status) 
                    VALUES (?, ?, ?, ?, ?, 'pending')";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssss", $user_name, $email, $gossip_title, $gossip_text, $image_name);
            
            if (mysqli_stmt_execute($stmt)) {
                $success_message = "Thank you! Your gossip has been submitted and is pending approval.";
                // Clear form
                $_POST = array();
            } else {
                $error_message = "Failed to submit gossip. Please try again.";
            }
        }
    }
}
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-container">
                <h2 class="section-title text-center">
                    <i class="fas fa-paper-plane"></i> Submit Your Gossip
                </h2>
                <p class="text-center text-muted mb-4">
                    Have an exclusive scoop? Share it with us! Your submission will be reviewed before publishing.
                </p>

                <?php if ($success_message): ?>
                    <div class="alert alert-success" data-auto-hide="5000">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" data-validate="true">
                    <div class="mb-3">
                        <label for="user_name" class="form-label">Your Name</label>
                        <input type="text" class="form-control" id="user_name" name="user_name" 
                               value="<?php echo isset($_POST['user_name']) ? htmlspecialchars($_POST['user_name']) : ''; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                        <small class="form-text text-muted">We'll never share your email publicly.</small>
                    </div>

                    <div class="mb-3">
                        <label for="gossip_title" class="form-label">Gossip Title</label>
                        <input type="text" class="form-control" id="gossip_title" name="gossip_title" 
                               value="<?php echo isset($_POST['gossip_title']) ? htmlspecialchars($_POST['gossip_title']) : ''; ?>" 
                               placeholder="e.g., Celebrity Spotted at Local Restaurant" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="gossip_text" class="form-label">Gossip Details</label>
                        <textarea class="form-control" id="gossip_text" name="gossip_text" rows="8" 
                                  data-max-length="1000" 
                                  placeholder="Share all the juicy details..." 
                                  required><?php echo isset($_POST['gossip_text']) ? htmlspecialchars($_POST['gossip_text']) : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/*" data-preview="image_preview">
                        <small class="form-text text-muted">Max file size: 5MB. Formats: JPG, PNG, GIF, WebP</small>
                        <img id="image_preview" src="" alt="Preview" class="img-fluid mt-3 rounded" style="display:none; max-height: 300px;">
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agree_terms" required>
                            <label class="form-check-label" for="agree_terms">
                                I agree that my submission may be edited and published on <?php echo SITE_NAME; ?>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-paper-plane"></i> Submit Gossip
                    </button>
                </form>
            </div>

            <!-- Submission Guidelines -->
            <div class="mt-5">
                <h4 class="mb-3"><i class="fas fa-info-circle"></i> Submission Guidelines</h4>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title text-success">
                                    <i class="fas fa-check"></i> Do's
                                </h5>
                                <ul class="mb-0">
                                    <li>Provide accurate information</li>
                                    <li>Include relevant details</li>
                                    <li>Upload clear images</li>
                                    <li>Be respectful</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title text-danger">
                                    <i class="fas fa-times"></i> Don'ts
                                </h5>
                                <ul class="mb-0">
                                    <li>Submit false information</li>
                                    <li>Use offensive language</li>
                                    <li>Violate privacy rights</li>
                                    <li>Post copyrighted content</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
