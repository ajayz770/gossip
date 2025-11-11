# Quick Setup Guide - Comments & Likes System

## 🚀 Quick Start (3 Steps)

### Step 1: Update Database (Required)

Run this SQL command in your MySQL database:

```sql
SOURCE database/migrate_comments_likes.sql;
```

**Or copy-paste this:**

```sql
USE gossip_db;

-- Add columns to posts table
ALTER TABLE posts 
ADD COLUMN IF NOT EXISTS likes_count INT DEFAULT 0 AFTER views,
ADD COLUMN IF NOT EXISTS comments_count INT DEFAULT 0 AFTER likes_count,
ADD INDEX IF NOT EXISTS idx_likes (likes_count);

-- Update comments table
ALTER TABLE comments 
ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER post_id,
ADD COLUMN IF NOT EXISTS user_email VARCHAR(100) AFTER user_name,
MODIFY COLUMN status ENUM('pending', 'approved', 'spam') DEFAULT 'approved',
ADD CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
ADD INDEX IF NOT EXISTS idx_user_id (user_id);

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
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_post_id (post_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Update existing counts
UPDATE posts p 
SET comments_count = (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id AND c.status = 'approved');

UPDATE posts p 
SET likes_count = (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id);
```

### Step 2: Test Likes

1. Visit any article page: `http://localhost/gossip1/article.php?slug=YOUR-POST-SLUG`
2. Scroll down to see the **Like button** (big heart button)
3. Click it - the count should update instantly!
4. Click again to unlike

### Step 3: Test Comments

**As a registered user:**
1. Login to your account
2. Visit an article
3. Scroll to the comments section
4. Write a comment and submit
5. It appears immediately!

**As a guest:**
1. Logout or open incognito window
2. Visit an article
3. Enter your name and email
4. Write and submit a comment

## ✅ Features Included

### For Users:
- ❤️ **Like posts** - One-click like/unlike with heart animation
- 💬 **Comment on posts** - Both registered users and guests can comment
- 👤 **User profiles** - Registered users show profile pictures
- 🕒 **Time stamps** - "5 minutes ago" style timestamps
- 📊 **Live counts** - See likes and comments count on all posts

### For Admins:
- 📋 **Comment management** - Approve, spam, or delete comments
- 🔍 **Filter comments** - View all, approved, pending, or spam
- 📈 **Quick stats** - See pending comment count in sidebar
- 🔗 **Quick access** - Jump to related posts from comments

## 📁 Files Created/Modified

### New Files:
- `ajax_like.php` - Handles like/unlike requests
- `admin/comments.php` - Admin comment management
- `database/migrate_comments_likes.sql` - Database migration
- `COMMENTS_LIKES_SYSTEM.md` - Full documentation

### Modified Files:
- `article.php` - Added likes button and comments section
- `index.php` - Shows likes/comments count on post cards
- `includes/functions.php` - Added comment and like functions
- `admin/includes/admin_header.php` - Added comments menu item
- `database/schema.sql` - Updated with new tables

## 🎨 UI Features

### Like Button:
- Beautiful heart icon
- Smooth animations
- Pink gradient when liked
- Real-time count updates
- No page reload needed!

### Comments Section:
- Clean, modern design
- User avatars
- "Registered User" badges
- Responsive layout
- Easy-to-use form

## 🔒 Security

- ✅ SQL injection prevention (prepared statements)
- ✅ XSS protection (output escaping)
- ✅ Input sanitization
- ✅ Duplicate like prevention
- ✅ IP tracking for guests
- ✅ Permission checks

## 📊 Where to See Counts

Likes and comments counts are displayed:
1. **Article page** - In the meta section below title
2. **Homepage** - On each post card
3. **Category pages** - On post listings
4. **Admin dashboard** - In the comments section

## 🛠️ Admin Access

To manage comments:
1. Login to admin panel: `/admin/login.php`
2. Click "Comments" in the sidebar
3. Use filter tabs to view different statuses
4. Click action buttons to approve/spam/delete

## 💡 Tips

1. **Encourage engagement** - Remind users they can like and comment
2. **Moderate regularly** - Check pending comments daily
3. **Respond to comments** - Engage with your audience
4. **Monitor spam** - Use the spam filter to keep quality high

## 🐛 Troubleshooting

**Likes not working?**
- Check browser console for JavaScript errors
- Verify `ajax_like.php` exists and is accessible
- Ensure database migration ran successfully

**Comments not showing?**
- Check comment status is 'approved'
- Verify database tables exist
- Check PHP error logs

**Counts not updating?**
- Run the UPDATE queries from Step 1 again
- Check database foreign keys are set up

## 📖 Full Documentation

For detailed information, see:
- `COMMENTS_LIKES_SYSTEM.md` - Complete system documentation
- `database/schema.sql` - Full database schema

## 🎉 You're Done!

Your gossip site now has a fully functional comments and likes system!

Test it out:
1. ✅ Like a post
2. ✅ Comment on a post
3. ✅ Check admin panel
4. ✅ See counts update

Enjoy your new engagement features! 🚀
