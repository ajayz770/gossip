<?php
include 'includes/config.php';
include 'includes/db_connect.php';

$page_title = "Home";
$meta_description = "Stay updated with the latest gossip, trending news, and entertainment stories from " . SITE_NAME;
include 'includes/header.php';

// Fetch featured posts for slider
$featured_sql = "SELECT * FROM posts WHERE status = 'published' ORDER BY views DESC LIMIT 5";
$featured_result = mysqli_query($conn, $featured_sql);

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * POSTS_PER_PAGE;

// Fetch latest posts
$posts_sql = "SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $posts_sql);
$posts_per_page = POSTS_PER_PAGE;
mysqli_stmt_bind_param($stmt, "ii", $posts_per_page, $offset);
mysqli_stmt_execute($stmt);
$posts_result = mysqli_stmt_get_result($stmt);

// Get total posts for pagination
$total_sql = "SELECT COUNT(*) as total FROM posts WHERE status = 'published'";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / POSTS_PER_PAGE);
?>

<div class="container">
    <!-- Hero Slider -->
    <div class="hero-slider">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php 
                $indicator_index = 0;
                mysqli_data_seek($featured_result, 0);
                while ($featured = mysqli_fetch_assoc($featured_result)): 
                ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo $indicator_index; ?>" 
                            class="<?php echo $indicator_index === 0 ? 'active' : ''; ?>"></button>
                    <?php $indicator_index++; ?>
                <?php endwhile; ?>
            </div>
            
            <div class="carousel-inner">
                <?php 
                $slide_index = 0;
                mysqli_data_seek($featured_result, 0);
                while ($featured = mysqli_fetch_assoc($featured_result)): 
                ?>
                    <div class="carousel-item <?php echo $slide_index === 0 ? 'active' : ''; ?>">
                        <div class="hero-slide">
                            <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $featured['image'] ?: 'placeholder.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($featured['title']); ?>">
                            <div class="hero-content">
                                <span class="hero-category"><?php echo htmlspecialchars($featured['category']); ?></span>
                                <h2 class="hero-title">
                                    <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $featured['slug']; ?>" class="text-white">
                                        <?php echo htmlspecialchars($featured['title']); ?>
                                    </a>
                                </h2>
                                <div class="hero-meta">
                                    <span><i class="far fa-clock"></i> <?php echo time_ago($featured['created_at']); ?></span>
                                    <span><i class="far fa-eye"></i> <?php echo number_format($featured['views']); ?> views</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $slide_index++; ?>
                <?php endwhile; ?>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <h2 class="section-title">Latest Gossip</h2>
            
            <div class="row">
                <?php while ($post = mysqli_fetch_assoc($posts_result)): ?>
                    <div class="col-md-6 fade-in">
                        <div class="post-card">
                            <div class="post-image">
                                <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $post['image'] ?: 'placeholder.jpg'; ?>" 
                                     alt="<?php echo htmlspecialchars($post['title']); ?>">
                                <span class="post-category"><?php echo htmlspecialchars($post['category']); ?></span>
                            </div>
                            <div class="post-content">
                                <h3 class="post-title">
                                    <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $post['slug']; ?>">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                    </a>
                                </h3>
                                <p class="post-excerpt">
                                    <?php echo truncate_text(strip_tags($post['content']), 120); ?>
                                </p>
                                <div class="post-meta">
                                    <span><i class="far fa-clock"></i> <?php echo time_ago($post['created_at']); ?></span>
                                    <span><i class="far fa-eye"></i> <?php echo number_format($post['views']); ?></span>
                                    <span><i class="far fa-heart"></i> <?php echo number_format($post['likes_count']); ?></span>
                                    <span><i class="far fa-comment"></i> <?php echo number_format($post['comments_count']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <?php include 'includes/sidebar.php'; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
