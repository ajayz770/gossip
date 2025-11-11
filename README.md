# 🔥 LankaBuzz - Fullstack Gossip Website

A modern, feature-rich gossip and entertainment news website built with PHP, MySQL, HTML5, CSS3, and JavaScript.

## 🚀 Features

### Frontend
- ✅ Modern, responsive design with Bootstrap 5
- ✅ Dynamic trending bar with latest news
- ✅ Category-based filtering
- ✅ User gossip submission system
- ✅ Interactive polls with real-time results
- ✅ Newsletter subscription
- ✅ Social media sharing
- ✅ SEO optimized with meta tags
- ✅ Fast loading with lazy image loading
- ✅ Mobile-friendly interface

### Backend (Admin Panel)
- ✅ Secure login system with password hashing
- ✅ Dashboard with statistics
- ✅ Full CRUD operations for posts
- ✅ User submission management (approve/reject)
- ✅ Poll creation and management
- ✅ Advertisement management
- ✅ Newsletter subscriber management
- ✅ Category management
- ✅ View tracking system

### Security
- ✅ SQL injection prevention with prepared statements
- ✅ XSS protection with input sanitization
- ✅ Password hashing with bcrypt
- ✅ Session management
- ✅ CSRF protection ready
- ✅ Secure file upload validation

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for SEO-friendly URLs)

## 🛠️ Installation

### 1. Setup Database

```bash
# Import the database schema
mysql -u root -p < database/schema.sql
```

Or manually:
1. Create a database named `gossip_db`
2. Import `database/schema.sql` using phpMyAdmin or MySQL command line

### 2. Configure Database Connection

Edit `includes/db_connect.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'gossip_db');
```

### 3. Configure Site Settings

Edit `includes/config.php`:
```php
define('SITE_NAME', 'YourSiteName');
define('SITE_URL', 'http://yourdomain.com');
define('ADMIN_EMAIL', 'admin@yourdomain.com');
```

### 4. Set Permissions

```bash
# Make uploads directory writable
chmod 755 assets/images/uploads/
```

### 5. Access Admin Panel

- URL: `http://yourdomain.com/admin`
- Default Username: `admin`
- Default Password: `admin123`

**⚠️ IMPORTANT: Change the default password immediately after first login!**

## 📁 Project Structure

```
gossip1/
├── admin/                  # Admin panel
│   ├── assets/            # Admin CSS/JS
│   ├── includes/          # Admin header/footer
│   ├── dashboard.php      # Admin dashboard
│   ├── posts.php          # Manage posts
│   ├── add_post.php       # Create new post
│   ├── edit_post.php      # Edit post
│   ├── submissions.php    # User submissions
│   ├── polls.php          # Manage polls
│   ├── ads.php            # Advertisement management
│   ├── newsletter.php     # Newsletter subscribers
│   └── login.php          # Admin login
├── assets/
│   ├── css/               # Stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Images and uploads
├── includes/
│   ├── config.php         # Site configuration
│   ├── db_connect.php     # Database connection
│   ├── functions.php      # Helper functions
│   ├── header.php         # Site header
│   ├── footer.php         # Site footer
│   └── sidebar.php        # Sidebar widgets
├── ajax/
│   ├── newsletter_subscribe.php
│   └── vote_poll.php
├── database/
│   └── schema.sql         # Database structure
├── index.php              # Homepage
├── article.php            # Single article page
├── categories.php         # Category listing
├── submit_gossip.php      # User submission form
├── about.php              # About page
├── contact.php            # Contact page
├── .htaccess              # Apache configuration
└── README.md              # This file
```

## 🎨 Customization

### Change Brand Colors

Edit `includes/config.php`:
```php
define('PRIMARY_COLOR', '#FFD700');    // Gold
define('SECONDARY_COLOR', '#000000');  // Black
define('ACCENT_COLOR', '#FF1493');     // Pink
```

### Add New Categories

Edit `includes/functions.php` in the `get_categories()` function:
```php
return ['Fashion', 'Local', 'Social Media', 'Entertainment', 'Politics', 'Sports', 'YourCategory'];
```

### Customize Email Settings

For newsletter and contact form emails, configure SMTP in your hosting panel or use PHPMailer library.

## 📊 Database Tables

- **users** - Admin users
- **posts** - Published articles
- **submissions** - User-submitted gossip
- **polls** - Poll questions and results
- **poll_votes** - Vote tracking (prevents duplicates)
- **trending** - Trending topics/celebrities
- **ads** - Advertisement codes
- **comments** - Article comments (bonus feature)
- **newsletter** - Email subscribers

## 🔐 Security Best Practices

1. **Change default admin password immediately**
2. **Use strong passwords** (min 12 characters)
3. **Enable HTTPS** with SSL certificate
4. **Regular backups** of database and files
5. **Keep PHP and MySQL updated**
6. **Limit file upload sizes** (already set to 5MB)
7. **Monitor error logs** regularly
8. **Use prepared statements** (already implemented)

## 🚀 Deployment

### cPanel Hosting

1. Upload all files to `public_html` directory
2. Create MySQL database via cPanel
3. Import `database/schema.sql`
4. Update `includes/db_connect.php` with database credentials
5. Set folder permissions: `uploads/` to 755
6. Access your site

### VPS/Dedicated Server

1. Configure Apache/Nginx virtual host
2. Enable mod_rewrite
3. Set up MySQL database
4. Configure PHP settings (upload limits, etc.)
5. Set proper file permissions
6. Enable SSL certificate

## 📈 SEO Optimization

- ✅ SEO-friendly URLs with .htaccess
- ✅ Dynamic meta tags for each page
- ✅ Open Graph tags for social sharing
- ✅ XML sitemap ready
- ✅ Schema markup ready
- ✅ Fast loading times
- ✅ Mobile responsive

### Generate Sitemap

Create `sitemap.php`:
```php
<?php
// Generate XML sitemap for search engines
// Add all your URLs here
?>
```

## 🎯 Monetization

### Google AdSense
1. Get approved for AdSense
2. Copy ad code
3. Go to Admin > Advertisements
4. Paste code and select position

### Monetag
1. Sign up at Monetag
2. Get your ad codes
3. Add via Admin panel

## 📱 Social Media Integration

Update social media links in:
- `includes/footer.php`
- `includes/sidebar.php`
- `about.php`

## 🐛 Troubleshooting

### Images not uploading
- Check folder permissions: `chmod 755 assets/images/uploads/`
- Verify PHP upload limits in php.ini

### Database connection error
- Verify credentials in `includes/db_connect.php`
- Check if MySQL service is running

### .htaccess not working
- Enable mod_rewrite: `a2enmod rewrite`
- Check AllowOverride in Apache config

### Session errors
- Ensure session directory is writable
- Check PHP session settings

## 📞 Support

For issues and questions:
- Check documentation
- Review error logs
- Contact your hosting support

## 📝 License

This project is open-source and available for personal and commercial use.

## 🎉 Credits

- **Bootstrap 5** - Frontend framework
- **Font Awesome** - Icons
- **Google Fonts** - Poppins font
- **jQuery** - JavaScript library

## 🔄 Updates & Maintenance

### Regular Tasks
- Backup database weekly
- Update PHP/MySQL versions
- Monitor disk space
- Review and approve submissions
- Check analytics
- Update content regularly

### Future Enhancements
- [ ] Comment system
- [ ] User registration
- [ ] Advanced search
- [ ] Email notifications
- [ ] Social media auto-posting
- [ ] Analytics dashboard
- [ ] Multi-language support

---

**Version:** 1.0.0  
**Last Updated:** 2024  
**Author:** Your Name

🌟 **Star this project if you find it useful!**
