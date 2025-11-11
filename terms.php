<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$page_title = "Terms of Service";
$meta_description = "Terms of Service for " . SITE_NAME . " - Rules and guidelines for using our website";
include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="section-title">Terms of Service</h1>
            <p class="text-muted mb-4">Last updated: <?php echo date('F j, Y'); ?></p>

            <div class="bg-light p-4 rounded mb-4">
                <p class="mb-0">
                    By accessing and using <?php echo SITE_NAME; ?>, you agree to be bound by these Terms of Service. 
                    Please read them carefully.
                </p>
            </div>

            <h3 class="mt-4 mb-3">1. Acceptance of Terms</h3>
            <p>
                By accessing this website, you agree to comply with these terms and conditions. If you do not 
                agree with any part of these terms, you should not use our website.
            </p>

            <h3 class="mt-4 mb-3">2. Use of Website</h3>
            <p>You agree to use this website only for lawful purposes and in a way that does not:</p>
            <ul>
                <li>Violate any laws or regulations</li>
                <li>Infringe on the rights of others</li>
                <li>Harass, abuse, or harm other users</li>
                <li>Distribute malware or harmful code</li>
                <li>Attempt to gain unauthorized access to our systems</li>
            </ul>

            <h3 class="mt-4 mb-3">3. User-Generated Content</h3>
            <p>When you submit content to our website (gossip, comments, etc.):</p>
            <ul>
                <li>You grant us a non-exclusive license to use, modify, and publish your content</li>
                <li>You confirm that you own the rights to the content or have permission to share it</li>
                <li>You agree that your content does not violate any laws or third-party rights</li>
                <li>We reserve the right to remove any content at our discretion</li>
            </ul>

            <h3 class="mt-4 mb-3">4. Intellectual Property</h3>
            <p>
                All content on this website, including text, images, logos, and design, is protected by copyright 
                and other intellectual property laws. You may not reproduce, distribute, or create derivative works 
                without our permission.
            </p>

            <h3 class="mt-4 mb-3">5. Disclaimer</h3>
            <p>
                The content on <?php echo SITE_NAME; ?> is for entertainment purposes only. We do not guarantee 
                the accuracy, completeness, or reliability of any information. Use of this website is at your own risk.
            </p>

            <h3 class="mt-4 mb-3">6. Limitation of Liability</h3>
            <p>
                We shall not be liable for any direct, indirect, incidental, or consequential damages arising 
                from your use of this website or inability to use it.
            </p>

            <h3 class="mt-4 mb-3">7. Third-Party Links</h3>
            <p>
                Our website may contain links to third-party websites. We are not responsible for the content 
                or privacy practices of these external sites.
            </p>

            <h3 class="mt-4 mb-3">8. Advertising</h3>
            <p>
                We display advertisements from third-party networks. These advertisers may use cookies and 
                other tracking technologies. We are not responsible for the content of these advertisements.
            </p>

            <h3 class="mt-4 mb-3">9. Modifications</h3>
            <p>
                We reserve the right to modify these Terms of Service at any time. Changes will be effective 
                immediately upon posting. Continued use of the website constitutes acceptance of the modified terms.
            </p>

            <h3 class="mt-4 mb-3">10. Termination</h3>
            <p>
                We reserve the right to terminate or suspend access to our website without prior notice for 
                any violation of these terms.
            </p>

            <h3 class="mt-4 mb-3">11. Governing Law</h3>
            <p>
                These terms shall be governed by and construed in accordance with the laws of Sri Lanka, 
                without regard to its conflict of law provisions.
            </p>

            <h3 class="mt-4 mb-3">12. Contact Information</h3>
            <p>
                For questions about these Terms of Service, please contact us at:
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
