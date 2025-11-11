<?php
include 'includes/config.php';
include 'includes/db_connect.php';
include 'includes/functions.php';

$category = isset($_GET['cat']) ? sanitize_input($_GET['cat']) : '';

if (empty($category)) {
    redirect(SITE_URL);
}

$page_title = $category . " - Category";
$meta_description = "Browse all " . $category . " gossip and news on " . SITE_NAME;

include 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * POSTS_PER_PAGE;

// Fetch posts by category
$posts_sql = "SELECT * FROM posts WHERE category = ? AND status = 'published' ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $posts_sql);
$posts_per_page = POSTS_PER_PAGE;
mysqli_stmt_bind_param($stmt, "sii", $category, $posts_per_page, $offset);
mysqli_stmt_execute($stmt);
$posts_result = mysqli_stmt_get_result($stmt);

// Get total posts for pagination
$total_sql = "SELECT COUNT(*) as total FROM posts WHERE category = ? AND status = 'published'";
$stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($stmt, "s", $category);
mysqli_stmt_execute($stmt);
$total_result = mysqli_stmt_get_result($stmt);
$total_row = mysqli_fetch_assoc($total_result);
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / POSTS_PER_PAGE);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">
                    <i class="fas fa-folder-open"></i> <?php echo htmlspecialchars($category); ?>
                </h2>
                <span class="badge bg-dark"><?php echo $total_posts; ?> articles</span>
            </div>

            <?php if (mysqli_num_rows($posts_result) > 0): ?>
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
                            <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $page - 1; ?>">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?cat=<?php echo urlencode($category); ?>&page=<?php echo $page + 1; ?>">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No articles found in this category yet.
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
