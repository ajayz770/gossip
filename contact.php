<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$page_title = "Contact Us";
$meta_description = "Get in touch with " . SITE_NAME . " - We'd love to hear from you!";

include 'includes/header.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email address!";
    } else {
        // Here you can add email sending functionality
        // For now, we'll just show a success message
        $success_message = "Thank you for contacting us! We'll get back to you soon.";
        $_POST = array();
    }
}
?>

<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="section-title text-center mb-4">Contact Us</h1>
            <p class="text-center text-muted mb-5">
                Have a question, suggestion, or feedback? We'd love to hear from you!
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

            <div class="row mb-5">
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded h-100">
                        <i class="fas fa-envelope fa-3x text-gold mb-3"></i>
                        <h5>Email Us</h5>
                        <p class="mb-0"><?php echo ADMIN_EMAIL; ?></p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded h-100">
                        <i class="fas fa-phone fa-3x text-gold mb-3"></i>
                        <h5>Call Us</h5>
                        <p class="mb-0">+94 XX XXX XXXX</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded h-100">
                        <i class="fas fa-map-marker-alt fa-3x text-gold mb-3"></i>
                        <h5>Visit Us</h5>
                        <p class="mb-0">Colombo, Sri Lanka</p>
                    </div>
                </div>
            </div>

            <div class="form-container">
                <form method="POST" data-validate="true">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                   required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" 
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="6" 
                                  required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <div class="text-center mt-5">
                <h4 class="mb-3">Follow Us on Social Media</h4>
                <div class="social-links justify-content-center">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
