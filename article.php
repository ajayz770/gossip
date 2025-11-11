<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// Get article by slug
$slug = isset($_GET['slug']) ? sanitize_input($_GET['slug']) : '';

if (empty($slug)) {
    redirect(SITE_URL);
}

$sql = "SELECT * FROM posts WHERE slug = ? AND status = 'published' LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $slug);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    redirect(SITE_URL);
}

// Increment views
increment_views($conn, $post['id']);

// Handle comment submission
$comment_message = '';
$comment_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $comment_text = $_POST['comment_text'];
    $user_id = is_user_logged_in() ? $_SESSION['user_id'] : null;
    $user_name = isset($_POST['user_name']) ? sanitize_input($_POST['user_name']) : '';
    $user_email = isset($_POST['user_email']) ? sanitize_input($_POST['user_email']) : '';
    
    $result = add_comment($conn, $post['id'], $comment_text, $user_id, $user_name, $user_email);
    
    if ($result['success']) {
        $comment_message = $result['message'];
        // Refresh post data to get updated comment count
        mysqli_data_seek($result, 0);
        $post = mysqli_fetch_assoc($result);
    } else {
        $comment_error = $result['message'];
    }
}

// Get comments
$comments_result = get_comments($conn, $post['id']);

// Check if user has liked this post
$user_id = is_user_logged_in() ? $_SESSION['user_id'] : null;
$has_liked = has_liked($conn, $post['id'], $user_id);

// Set meta tags
$page_title = $post['title'];
$meta_description = $post['meta_description'] ?: truncate_text(strip_tags($post['content']), 160);
$meta_keywords = $post['meta_keywords'] ?: $post['category'] . ', gossip, news';
$og_image = $post['image'];

include 'includes/header.php';

// Get related posts
$related_sql = "SELECT * FROM posts WHERE category = ? AND id != ? AND status = 'published' ORDER BY RAND() LIMIT 3";
$stmt = mysqli_prepare($conn, $related_sql);
mysqli_stmt_bind_param($stmt, "si", $post['category'], $post['id']);
mysqli_stmt_execute($stmt);
$related_result = mysqli_stmt_get_result($stmt);

$current_url = SITE_URL . '/article.php?slug=' . $post['slug'];
?>

<div class="container mt-4">
    <div class="row">
        <!-- Article Content -->
        <div class="col-lg-8">
            <article class="article-container">
                <!-- Article Header -->
                <div class="article-header">
                    <span class="hero-category"><?php echo htmlspecialchars($post['category']); ?></span>
                    <h1 class="article-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                    <div class="article-meta">
                        <span><i class="far fa-calendar"></i> <?php echo format_date($post['created_at']); ?></span>
                        <span><i class="far fa-clock"></i> <?php echo time_ago($post['created_at']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo number_format($post['views']); ?> views</span>
                        <span><i class="far fa-heart"></i> <?php echo number_format($post['likes_count']); ?> likes</span>
                        <span><i class="far fa-comment"></i> <?php echo number_format($post['comments_count']); ?> comments</span>
                    </div>
                </div>

                <!-- Featured Image -->
                <?php if ($post['image']): ?>
                    <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $post['image']; ?>" 
                         alt="<?php echo htmlspecialchars($post['title']); ?>" 
                         class="article-image">
                <?php endif; ?>

                <!-- Article Content -->
                <div class="article-content">
                    <?php echo $post['content']; ?>
                </div>

                <!-- Like Button -->
                <div class="like-section my-4">
                    <button class="btn-like <?php echo $has_liked ? 'liked' : ''; ?>" 
                            id="likeBtn" 
                            data-post-id="<?php echo $post['id']; ?>">
                        <i class="<?php echo $has_liked ? 'fas' : 'far'; ?> fa-heart"></i>
                        <span id="likeCount"><?php echo number_format($post['likes_count']); ?></span>
                        <span id="likeText"><?php echo $has_liked ? 'Liked' : 'Like'; ?></span>
                    </button>
                </div>

                <!-- Share Buttons -->
                <div class="share-buttons">
                    <strong>Share this article:</strong>
                    <a href="javascript:void(0)" onclick="shareOnFacebook('<?php echo $current_url; ?>', '<?php echo addslashes($post['title']); ?>')" 
                       class="share-btn share-facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="javascript:void(0)" onclick="shareOnTwitter('<?php echo $current_url; ?>', '<?php echo addslashes($post['title']); ?>')" 
                       class="share-btn share-twitter">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="javascript:void(0)" onclick="shareOnWhatsApp('<?php echo $current_url; ?>', '<?php echo addslashes($post['title']); ?>')" 
                       class="share-btn share-whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="javascript:void(0)" onclick="shareOnLinkedIn('<?php echo $current_url; ?>', '<?php echo addslashes($post['title']); ?>')" 
                       class="share-btn share-linkedin">
                        <i class="fab fa-linkedin-in"></i> LinkedIn
                    </a>
                </div>

                <!-- Related Posts -->
                <?php if (mysqli_num_rows($related_result) > 0): ?>
                    <div class="related-posts mt-5">
                        <h3 class="section-title">Related Articles</h3>
                        <div class="row">
                            <?php while ($related = mysqli_fetch_assoc($related_result)): ?>
                                <div class="col-md-4">
                                    <div class="post-card">
                                        <div class="post-image">
                                            <img src="<?php echo SITE_URL; ?>/assets/images/uploads/<?php echo $related['image'] ?: 'placeholder.jpg'; ?>" 
                                                 alt="<?php echo htmlspecialchars($related['title']); ?>">
                                            <span class="post-category"><?php echo htmlspecialchars($related['category']); ?></span>
                                        </div>
                                        <div class="post-content">
                                            <h4 class="post-title">
                                                <a href="<?php echo SITE_URL; ?>/article.php?slug=<?php echo $related['slug']; ?>">
                                                    <?php echo htmlspecialchars($related['title']); ?>
                                                </a>
                                            </h4>
                                            <div class="post-meta">
                                                <span><i class="far fa-clock"></i> <?php echo time_ago($related['created_at']); ?></span>
                                                <span><i class="far fa-eye"></i> <?php echo number_format($related['views']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Comments Section -->
                <div class="comments-section mt-5">
                    <h3 class="section-title">
                        <i class="far fa-comments"></i> Comments (<?php echo mysqli_num_rows($comments_result); ?>)
                    </h3>

                    <?php if ($comment_message): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> <?php echo $comment_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($comment_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $comment_error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Comment Form -->
                    <div class="comment-form-container mb-4">
                        <h4>Leave a Comment</h4>
                        <form method="POST" action="" class="comment-form">
                            <?php if (!is_user_logged_in()): ?>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="user_name" class="form-control" 
                                               placeholder="Your Name *" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="email" name="user_email" class="form-control" 
                                               placeholder="Your Email *" required>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p class="text-muted mb-3">
                                    <i class="fas fa-user"></i> Commenting as 
                                    <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                                </p>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <textarea name="comment_text" class="form-control" rows="4" 
                                          placeholder="Write your comment here..." required></textarea>
                            </div>
                            
                            <button type="submit" name="submit_comment" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Post Comment
                            </button>
                        </form>
                    </div>

                    <!-- Comments List -->
                    <div class="comments-list">
                        <?php if (mysqli_num_rows($comments_result) > 0): ?>
                            <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
                                <div class="comment-item">
                                    <div class="comment-avatar">
                                        <?php if ($comment['profile_picture']): ?>
                                            <img src="<?php echo htmlspecialchars($comment['profile_picture']); ?>" 
                                                 alt="<?php echo htmlspecialchars($comment['user_name']); ?>">
                                        <?php else: ?>
                                            <i class="fas fa-user-circle fa-3x text-muted"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="comment-content">
                                        <div class="comment-header">
                                            <strong><?php echo htmlspecialchars($comment['user_name']); ?></strong>
                                            <?php if ($comment['user_id']): ?>
                                                <span class="badge bg-primary ms-2">Registered User</span>
                                            <?php endif; ?>
                                            <span class="comment-date">
                                                <i class="far fa-clock"></i> <?php echo time_ago($comment['created_at']); ?>
                                            </span>
                                        </div>
                                        <div class="comment-text">
                                            <?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="no-comments">
                                <i class="far fa-comment-slash fa-3x text-muted mb-3"></i>
                                <p>No comments yet. Be the first to comment!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <?php include 'includes/sidebar.php'; ?>
        </div>
    </div>
</div>

<style>
/* Like Button Styles */
.like-section {
    text-align: center;
    padding: 20px 0;
    border-top: 2px solid #f0f0f0;
    border-bottom: 2px solid #f0f0f0;
}

.btn-like {
    background: white;
    border: 2px solid #e0e0e0;
    padding: 15px 40px;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-like i {
    font-size: 1.3rem;
    transition: all 0.3s ease;
}

.btn-like:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-color: #ff1493;
}

.btn-like.liked {
    background: linear-gradient(135deg, #ff1493 0%, #ff69b4 100%);
    color: white;
    border-color: #ff1493;
}

.btn-like.liked i {
    color: white;
    animation: heartBeat 0.5s ease;
}

@keyframes heartBeat {
    0%, 100% { transform: scale(1); }
    25% { transform: scale(1.3); }
    50% { transform: scale(1.1); }
}

/* Comments Section Styles */
.comments-section {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 15px;
}

.comment-form-container {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.comment-form textarea {
    resize: vertical;
    min-height: 100px;
}

.comments-list {
    margin-top: 30px;
}

.comment-item {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.comment-item:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.comment-avatar {
    flex-shrink: 0;
}

.comment-avatar img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.comment-content {
    flex-grow: 1;
}

.comment-header {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.comment-header strong {
    color: #333;
    font-size: 1.05rem;
}

.comment-date {
    color: #999;
    font-size: 0.9rem;
    margin-left: auto;
}

.comment-text {
    color: #555;
    line-height: 1.6;
}

.no-comments {
    text-align: center;
    padding: 60px 20px;
    color: #999;
}

.badge.bg-primary {
    background-color: <?php echo PRIMARY_COLOR; ?> !important;
    color: <?php echo SECONDARY_COLOR; ?> !important;
}
</style>

<script>
// Track post click
function trackClick(clickType, targetId, targetUrl, targetTitle) {
    fetch('<?php echo SITE_URL; ?>/ajax_track_click.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'click_type=' + clickType + '&target_id=' + targetId + '&target_url=' + encodeURIComponent(targetUrl) + '&target_title=' + encodeURIComponent(targetTitle)
    }).catch(error => console.log('Click tracking error:', error));
}

// Track post view on load
document.addEventListener('DOMContentLoaded', function() {
    // Track this post view as a click
    trackClick('post', <?php echo $post['id']; ?>, window.location.href, '<?php echo addslashes($post['title']); ?>');
});

// Like button functionality
document.addEventListener('DOMContentLoaded', function() {
    const likeBtn = document.getElementById('likeBtn');
    
    if (likeBtn) {
        likeBtn.addEventListener('click', function() {
            const postId = this.getAttribute('data-post-id');
            const icon = this.querySelector('i');
            const countSpan = document.getElementById('likeCount');
            const textSpan = document.getElementById('likeText');
            
            // Disable button during request
            this.disabled = true;
            
            // Send AJAX request
            fetch('<?php echo SITE_URL; ?>/ajax_like.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'post_id=' + postId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    if (data.liked) {
                        this.classList.add('liked');
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                        textSpan.textContent = 'Liked';
                    } else {
                        this.classList.remove('liked');
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                        textSpan.textContent = 'Like';
                    }
                    countSpan.textContent = data.like_count.toLocaleString();
                } else {
                    alert(data.message || 'Failed to update like');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            })
            .finally(() => {
                // Re-enable button
                this.disabled = false;
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
