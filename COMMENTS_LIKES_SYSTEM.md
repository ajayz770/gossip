# Comments and Likes System Documentation

## Overview

The gossip site now includes a complete comments and likes system that allows users to:
- Like posts (both registered users and guests via IP tracking)
- Comment on posts (registered users and guests)
- View comments with user profiles
- Admin moderation of comments

## Features

### 1. Likes System

**For Users:**
- ❤️ One-click like/unlike button
- Real-time AJAX updates (no page reload)
- Visual feedback with animations
- Like count displayed on posts
- Persistent likes (tracked by user ID or IP address)

**Technical Details:**
- Registered users: Tracked by `user_id`
- Guest users: Tracked by `ip_address`
- Prevents duplicate likes
- Updates post `likes_count` automatically
- Beautiful heart animation on like

### 2. Comments System

**For Users:**
- Comment on any published post
- Registered users: Auto-fill name and email
- Guest users: Provide name and email
- Real-time comment display
- User avatars for registered users
- Timestamp with "time ago" format

**For Admins:**
- Approve/reject comments
- Mark comments as spam
- Delete comments
- Filter by status (all, approved, pending, spam)
- View comment author details
- Quick access to related posts

## Database Schema

### Comments Table
```sql
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NULL,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(100),
    comment_text TEXT NOT NULL,
    status ENUM('pending', 'approved', 'spam') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

### Likes Table
```sql
CREATE TABLE likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NULL,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_like (post_id, user_id),
    UNIQUE KEY unique_ip_like (post_id, ip_address),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Posts Table Updates
Added columns:
- `likes_count INT DEFAULT 0` - Cached like count for performance
- `comments_count INT DEFAULT 0` - Cached comment count for performance

## File Structure

```
gossip1/
├── ajax_like.php                 # AJAX handler for like/unlike
├── article.php                   # Updated with comments & likes
├── index.php                     # Updated to show counts
├── admin/
│   └── comments.php              # Admin comment management
├── includes/
│   └── functions.php             # Comment & like functions
└── database/
    └── migrate_comments_likes.sql # Migration script
```

## Setup Instructions

### Step 1: Run Database Migration

Execute the migration script to update your database:

```sql
SOURCE database/migrate_comments_likes.sql;
```

Or run manually:

```sql
USE gossip_db;

-- Add columns to posts table
ALTER TABLE posts 
ADD COLUMN IF NOT EXISTS likes_count INT DEFAULT 0 AFTER views,
ADD COLUMN IF NOT EXISTS comments_count INT DEFAULT 0 AFTER likes_count;

-- Update comments table
ALTER TABLE comments 
ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER post_id,
ADD COLUMN IF NOT EXISTS user_email VARCHAR(100) AFTER user_name;

-- Create likes table
CREATE TABLE IF NOT EXISTS likes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NULL,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_like (post_id, user_id),
    UNIQUE KEY unique_ip_like (post_id, ip_address),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Step 2: Test the Features

1. **Test Likes:**
   - Visit any article page
   - Click the heart button
   - Verify the count updates
   - Click again to unlike

2. **Test Comments (Registered User):**
   - Login to your account
   - Visit an article
   - Scroll to comments section
   - Write and submit a comment
   - Verify it appears immediately

3. **Test Comments (Guest User):**
   - Logout or use incognito mode
   - Visit an article
   - Fill in name and email
   - Submit a comment
   - Verify it appears

4. **Test Admin Moderation:**
   - Login to admin panel
   - Go to "Comments" in sidebar
   - View all comments
   - Test approve/spam/delete actions

## Functions Reference

### Comment Functions

#### `add_comment($conn, $post_id, $comment_text, $user_id, $user_name, $user_email)`
Adds a new comment to a post.

**Parameters:**
- `$conn` - Database connection
- `$post_id` - Post ID
- `$comment_text` - Comment content
- `$user_id` - User ID (null for guests)
- `$user_name` - Commenter name
- `$user_email` - Commenter email

**Returns:** Array with `success` and `message`

#### `get_comments($conn, $post_id, $status = 'approved')`
Retrieves comments for a post.

**Parameters:**
- `$conn` - Database connection
- `$post_id` - Post ID
- `$status` - Comment status filter

**Returns:** MySQLi result set

#### `get_comment_count($conn, $post_id)`
Gets the number of approved comments for a post.

#### `update_comment_count($conn, $post_id)`
Updates the cached comment count in posts table.

#### `delete_comment($conn, $comment_id, $user_id, $is_admin)`
Deletes a comment (with permission check).

### Like Functions

#### `toggle_like($conn, $post_id, $user_id = null)`
Toggles like status for a post.

**Parameters:**
- `$conn` - Database connection
- `$post_id` - Post ID
- `$user_id` - User ID (null for guests)

**Returns:** Array with `success`, `liked`, and `message`

#### `has_liked($conn, $post_id, $user_id = null)`
Checks if user/IP has liked a post.

**Returns:** Boolean

#### `get_like_count($conn, $post_id)`
Gets the number of likes for a post.

#### `update_like_count($conn, $post_id)`
Updates the cached like count in posts table.

## Usage Examples

### Check if User Liked a Post

```php
$user_id = is_user_logged_in() ? $_SESSION['user_id'] : null;
$has_liked = has_liked($conn, $post_id, $user_id);

if ($has_liked) {
    echo "You liked this post!";
}
```

### Add a Comment

```php
$result = add_comment($conn, $post_id, $comment_text, $user_id, $user_name, $user_email);

if ($result['success']) {
    echo "Comment added!";
} else {
    echo $result['message'];
}
```

### Display Comments

```php
$comments = get_comments($conn, $post_id);

while ($comment = mysqli_fetch_assoc($comments)) {
    echo "<div class='comment'>";
    echo "<strong>" . htmlspecialchars($comment['user_name']) . "</strong>";
    echo "<p>" . htmlspecialchars($comment['comment_text']) . "</p>";
    echo "</div>";
}
```

## UI Components

### Like Button

The like button features:
- Heart icon (outline when not liked, filled when liked)
- Like count display
- Smooth animations
- Color change on hover
- Disabled state during AJAX request

### Comment Form

Features:
- Auto-fill for registered users
- Name and email fields for guests
- Large textarea for comment
- Submit button with icon
- Success/error messages

### Comment Display

Each comment shows:
- User avatar (profile picture or default icon)
- Username
- "Registered User" badge for logged-in users
- Time ago timestamp
- Comment text with line breaks preserved

## Admin Features

### Comment Management Page

Located at: `/admin/comments.php`

**Features:**
- Filter tabs (All, Approved, Pending, Spam)
- Comment count badges
- Quick actions (Approve, Spam, Delete)
- View related post
- Author information
- Responsive table layout

**Actions:**
- **Approve:** Changes status to 'approved'
- **Mark as Spam:** Changes status to 'spam'
- **Delete:** Permanently removes comment

## Styling

### Like Button Styles
- Default: White background, gray border
- Hover: Pink border, slight lift
- Liked: Pink gradient background
- Animation: Heart beat effect

### Comment Styles
- Clean card-based design
- Hover effects on comments
- Avatar circles
- Badge for registered users
- Responsive layout

## Security Features

1. **SQL Injection Prevention:** All queries use prepared statements
2. **XSS Protection:** All output is escaped with `htmlspecialchars()`
3. **Input Sanitization:** Comments are sanitized before storage
4. **Duplicate Prevention:** Unique constraints on likes table
5. **Permission Checks:** Users can only delete their own comments
6. **IP Tracking:** Prevents guest users from liking multiple times

## Performance Optimizations

1. **Cached Counts:** `likes_count` and `comments_count` stored in posts table
2. **AJAX Likes:** No page reload required
3. **Indexed Columns:** Database indexes on foreign keys
4. **Efficient Queries:** JOIN operations for comment retrieval

## Troubleshooting

### Likes not working
- Check if `ajax_like.php` is accessible
- Verify JavaScript console for errors
- Check database connection
- Ensure likes table exists

### Comments not appearing
- Check comment status (should be 'approved')
- Verify `get_comments()` function
- Check database foreign keys
- Ensure post_id is correct

### Count not updating
- Run `update_comment_count()` manually
- Check triggers or update functions
- Verify database permissions

## Future Enhancements

Consider adding:
1. Comment replies/threading
2. Comment editing
3. Like notifications
4. Comment reactions (not just likes)
5. Comment sorting options
6. Pagination for comments
7. Real-time updates with WebSockets
8. Comment reporting system
9. User mention system (@username)
10. Rich text editor for comments

## API Endpoints

### AJAX Like Endpoint

**URL:** `/ajax_like.php`

**Method:** POST

**Parameters:**
- `post_id` (integer) - ID of the post to like

**Response:**
```json
{
    "success": true,
    "liked": true,
    "like_count": 42,
    "message": "Post liked"
}
```

## Best Practices

1. **Always sanitize user input**
2. **Use prepared statements for database queries**
3. **Escape output to prevent XSS**
4. **Validate data on both client and server side**
5. **Provide user feedback for all actions**
6. **Handle errors gracefully**
7. **Keep UI responsive and fast**
8. **Test with both registered and guest users**

## Support

For issues or questions:
1. Check database schema matches documentation
2. Verify all files are uploaded
3. Check PHP error logs
4. Test with browser console open
5. Ensure JavaScript is enabled

---

**Congratulations!** Your gossip site now has a complete comments and likes system! 🎉
