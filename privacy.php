<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$page_title = "Privacy Policy";
$meta_description = "Privacy Policy for " . SITE_NAME . " - How we collect, use, and protect your information";
include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="section-title">Privacy Policy</h1>
            <p class="text-muted mb-4">Last updated: <?php echo date('F j, Y'); ?></p>

            <div class="bg-light p-4 rounded mb-4">
                <p class="mb-0">
                    At <?php echo SITE_NAME; ?>, we are committed to protecting your privacy. 
                    This Privacy Policy explains how we collect, use, and safeguard your information.
                </p>
            </div>

            <h3 class="mt-4 mb-3">1. Information We Collect</h3>
            <p>We collect information that you provide directly to us, including:</p>
            <ul>
                <li>Name and email address (when submitting gossip or subscribing to newsletter)</li>
                <li>IP address and browser information</li>
                <li>Cookies and usage data</li>
                <li>Any content you submit to our website</li>
            </ul>

            <h3 class="mt-4 mb-3">2. How We Use Your Information</h3>
            <p>We use the collected information for:</p>
            <ul>
                <li>Providing and improving our services</li>
                <li>Sending newsletters (only if you subscribe)</li>
                <li>Responding to your inquiries</li>
                <li>Analyzing website usage and trends</li>
                <li>Preventing fraud and abuse</li>
            </ul>

            <h3 class="mt-4 mb-3">3. Cookies</h3>
            <p>
                We use cookies to enhance your browsing experience. Cookies are small files stored on your device 
                that help us remember your preferences and track website usage. You can disable cookies in your 
                browser settings, but some features may not work properly.
            </p>

            <h3 class="mt-4 mb-3">4. Third-Party Services</h3>
            <p>We may use third-party services such as:</p>
            <ul>
                <li><strong>Google Analytics:</strong> To analyze website traffic</li>
                <li><strong>Advertising Networks:</strong> To display relevant ads</li>
                <li><strong>Social Media Platforms:</strong> For sharing content</li>
            </ul>
            <p>These services have their own privacy policies and may collect data independently.</p>

            <h3 class="mt-4 mb-3">5. Data Security</h3>
            <p>
                We implement appropriate security measures to protect your personal information. However, 
                no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.
            </p>

            <h3 class="mt-4 mb-3">6. Your Rights</h3>
            <p>You have the right to:</p>
            <ul>
                <li>Access your personal data</li>
                <li>Request correction of inaccurate data</li>
                <li>Request deletion of your data</li>
                <li>Unsubscribe from newsletters at any time</li>
                <li>Opt-out of cookies</li>
            </ul>

            <h3 class="mt-4 mb-3">7. Children's Privacy</h3>
            <p>
                Our website is not intended for children under 13 years of age. We do not knowingly collect 
                personal information from children.
            </p>

            <h3 class="mt-4 mb-3">8. Changes to Privacy Policy</h3>
            <p>
                We may update this Privacy Policy from time to time. Changes will be posted on this page 
                with an updated revision date.
            </p>

            <h3 class="mt-4 mb-3">9. Contact Us</h3>
            <p>
                If you have any questions about this Privacy Policy, please contact us at:
                <br><strong>Email:</strong> <?php echo ADMIN_EMAIL; ?>
            </p>

            <div class="text-center mt-5">
                <a href="<?php echo SITE_URL; ?>" class="btn btn-primary">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
