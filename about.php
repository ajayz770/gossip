<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$page_title = "About Us";
$meta_description = "Learn more about " . SITE_NAME . " - Your trusted source for the latest gossip and trending news";

include 'includes/header.php';
?>

<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="section-title text-center mb-4">About <?php echo SITE_NAME; ?></h1>
            
            <div class="row align-items-center mb-5">
                <div class="col-md-6">
                    <img src="<?php echo SITE_URL; ?>/assets/images/about-banner.jpg" 
                         alt="About Us" class="img-fluid rounded shadow">
                </div>
                <div class="col-md-6">
                    <h3 class="mb-3">Who We Are</h3>
                    <p class="lead">
                        <?php echo SITE_NAME; ?> is your go-to destination for the latest gossip, trending news, 
                        and entertainment stories from around the world.
                    </p>
                    <p>
                        We bring you exclusive scoops, celebrity updates, fashion trends, and everything 
                        that's buzzing in the entertainment industry. Our team works around the clock to 
                        deliver fresh, engaging content that keeps you in the loop.
                    </p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded">
                        <i class="fas fa-newspaper fa-3x text-gold mb-3"></i>
                        <h4>Latest News</h4>
                        <p>Breaking stories and exclusive scoops delivered daily</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded">
                        <i class="fas fa-users fa-3x text-gold mb-3"></i>
                        <h4>Community Driven</h4>
                        <p>Submit your own gossip and be part of the conversation</p>
                    </div>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="p-4 bg-light rounded">
                        <i class="fas fa-shield-alt fa-3x text-gold mb-3"></i>
                        <h4>Trusted Source</h4>
                        <p>Verified information from reliable sources</p>
                    </div>
                </div>
            </div>

            <div class="bg-light p-5 rounded mb-5">
                <h3 class="mb-4 text-center">Our Mission</h3>
                <p class="text-center lead">
                    To provide entertaining, engaging, and accurate gossip content while maintaining 
                    ethical journalism standards. We believe in the power of storytelling and aim to 
                    create a platform where everyone can stay updated with the latest buzz.
                </p>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <h4><i class="fas fa-bullseye text-gold"></i> What We Cover</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Celebrity News & Updates</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Fashion & Style Trends</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Entertainment Industry</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Social Media Buzz</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Local & International Gossip</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Exclusive Interviews</li>
                    </ul>
                </div>
                <div class="col-md-6 mb-4">
                    <h4><i class="fas fa-heart text-gold"></i> Why Choose Us</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> Daily Fresh Content</li>
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> User-Friendly Interface</li>
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> Mobile Responsive Design</li>
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> Community Engagement</li>
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> Fast Loading Speed</li>
                        <li class="mb-2"><i class="fas fa-star text-warning"></i> Ad-Free Reading Experience</li>
                    </ul>
                </div>
            </div>

            <div class="text-center mt-5">
                <h4 class="mb-3">Join Our Community</h4>
                <p class="mb-4">Stay connected with us on social media for instant updates!</p>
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
