# Visitor Tracking System Documentation

## Overview

Your gossip site now has a comprehensive **Real Visitor Tracking System** that tracks:
- ✅ **Unique Visitors** - Real people, not bots (tracked by IP)
- ✅ **Page Views** - Every page visit with details
- ✅ **Click Tracking** - Track clicks on posts, links, and buttons
- ✅ **Daily Statistics** - Aggregated data for performance
- ✅ **Visitor Insights** - Browser, device, OS detection

## Features

### 1. Real Visitor Tracking
- **Unique visitor identification** by IP address
- **Browser detection** (Chrome, Firefox, Safari, Edge, etc.)
- **Device type detection** (Desktop, Mobile, Tablet)
- **Operating system detection** (Windows, Mac, Linux, Android, iOS)
- **Visit count** for returning visitors
- **First and last visit timestamps**

### 2. Page View Tracking
- Track every page visit automatically
- Store page URL and title
- Track referrer (where visitors came from)
- Session-based tracking
- No manual code needed on pages

### 3. Click Tracking
- Track clicks on posts
- Track link clicks
- Track button clicks
- Track category clicks
- Custom click types supported

### 4. Admin Dashboard Statistics
- **Unique Visitors** - Total and today
- **Page Views** - Total and today
- **Total Clicks** - Total and today
- **New Visitors Today**
- **Top Pages** - Most visited pages
- **Click Breakdown** - By type (posts, links, etc.)

## Database Schema

### Tables Created

#### 1. `visitors` Table
Stores unique visitor information:
```sql
- id (Primary Key)
- ip_address (Unique)
- user_agent
- browser (Chrome, Firefox, etc.)
- device (Desktop, Mobile, Tablet)
- os (Windows, Mac, Linux, etc.)
- country
- first_visit
- last_visit
- visit_count
```

#### 2. `page_views` Table
Tracks all page visits:
```sql
- id (Primary Key)
- visitor_id (Foreign Key)
- page_url
- page_title
- referrer
- session_id
- viewed_at
```

#### 3. `click_tracking` Table
Tracks all clicks:
```sql
- id (Primary Key)
- visitor_id (Foreign Key)
- click_type (post, link, button, category, other)
- target_id
- target_url
- target_title
- clicked_at
```

#### 4. `daily_stats` Table
Aggregated daily statistics:
```sql
- id (Primary Key)
- stat_date (Unique)
- unique_visitors
- total_page_views
- total_clicks
- new_visitors
- returning_visitors
```

## Setup Instructions

### Step 1: Run Database Migration

Execute the SQL script to create all necessary tables:

```sql
SOURCE database/visitor_tracking.sql;
```

Or run manually in your MySQL:

```sql
USE gossip_db;

-- Create visitors table
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    browser VARCHAR(50),
    device VARCHAR(50),
    os VARCHAR(50),
    country VARCHAR(100),
    first_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_visit TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    visit_count INT DEFAULT 1,
    UNIQUE KEY unique_visitor (ip_address),
    INDEX idx_ip (ip_address),
    INDEX idx_last_visit (last_visit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create page_views table
CREATE TABLE IF NOT EXISTS page_views (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT,
    page_url VARCHAR(500),
    page_title VARCHAR(255),
    referrer VARCHAR(500),
    session_id VARCHAR(100),
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
    INDEX idx_visitor (visitor_id),
    INDEX idx_page_url (page_url(255)),
    INDEX idx_viewed_at (viewed_at),
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create click_tracking table
CREATE TABLE IF NOT EXISTS click_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT,
    click_type ENUM('post', 'link', 'button', 'category', 'other') DEFAULT 'other',
    target_id INT,
    target_url VARCHAR(500),
    target_title VARCHAR(255),
    clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
    INDEX idx_visitor (visitor_id),
    INDEX idx_click_type (click_type),
    INDEX idx_target_id (target_id),
    INDEX idx_clicked_at (clicked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create daily_stats table
CREATE TABLE IF NOT EXISTS daily_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_date DATE NOT NULL,
    unique_visitors INT DEFAULT 0,
    total_page_views INT DEFAULT 0,
    total_clicks INT DEFAULT 0,
    new_visitors INT DEFAULT 0,
    returning_visitors INT DEFAULT 0,
    UNIQUE KEY unique_date (stat_date),
    INDEX idx_date (stat_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Step 2: Verify Tracking is Active

1. Visit your website homepage
2. Navigate to a few pages
3. Click on some posts
4. Login to admin panel: `/admin/dashboard.php`
5. Check the **Real Visitor Statistics** section

You should see:
- Your visit counted as a unique visitor
- Page views incrementing
- Clicks being tracked

### Step 3: Test the Dashboard

The admin dashboard now shows:

**Visitor Statistics (Top Section):**
- Unique Visitors (Last 30 Days)
- Total Page Views
- Total Clicks
- New Visitors Today

**Visitor Insights (Bottom Section):**
- Top Pages (Most visited)
- Click Statistics (Breakdown by type)

## How It Works

### Automatic Tracking

The system automatically tracks visitors on all public pages:

1. **Visitor Detection:**
   - When someone visits your site, their IP is captured
   - Browser, device, and OS are detected
   - A unique visitor ID is created or retrieved

2. **Page View Tracking:**
   - Every page load is recorded
   - Page URL and title are stored
   - Referrer (previous page) is tracked

3. **Click Tracking:**
   - Post clicks are tracked automatically
   - Can track custom clicks via JavaScript

### Files Created/Modified

**New Files:**
- `database/visitor_tracking.sql` - Database schema
- `includes/track_visitor.php` - Visitor tracking initialization
- `ajax_track_click.php` - AJAX click tracking handler

**Modified Files:**
- `includes/functions.php` - Added 15+ tracking functions
- `includes/header.php` - Added automatic visitor tracking
- `admin/dashboard.php` - Added visitor statistics display
- `article.php` - Added click tracking JavaScript

## Functions Reference

### Core Tracking Functions

#### `get_visitor_id($conn)`
Gets or creates a visitor ID based on IP address.

**Returns:** Visitor ID (integer)

#### `track_page_view($conn, $visitor_id, $page_url, $page_title)`
Tracks a page view.

**Parameters:**
- `$visitor_id` - Visitor ID
- `$page_url` - Current page URL
- `$page_title` - Page title

#### `track_click($conn, $visitor_id, $click_type, $target_id, $target_url, $target_title)`
Tracks a click event.

**Parameters:**
- `$visitor_id` - Visitor ID
- `$click_type` - Type: 'post', 'link', 'button', 'category', 'other'
- `$target_id` - ID of clicked item (optional)
- `$target_url` - URL of clicked item
- `$target_title` - Title of clicked item

### Statistics Functions

#### `get_visitor_stats($conn, $days = 30)`
Gets visitor statistics for specified days.

**Returns:** Array with:
- `total_unique_visitors`
- `total_visits`
- `today_new_visitors`
- `today_visitors`

#### `get_page_view_stats($conn, $days = 30)`
Gets page view statistics.

**Returns:** Array with:
- `total_page_views`
- `unique_viewers`
- `today_page_views`

#### `get_click_stats($conn, $days = 30)`
Gets click statistics.

**Returns:** Array with:
- `total_clicks`
- `today_clicks`
- `post_clicks`
- `link_clicks`

#### `get_top_pages($conn, $limit = 10)`
Gets most visited pages.

**Returns:** MySQLi result set

### Helper Functions

#### `get_browser_name($user_agent)`
Detects browser from user agent.

**Returns:** Browser name (Chrome, Firefox, Safari, etc.)

#### `get_device_type($user_agent)`
Detects device type.

**Returns:** 'Desktop', 'Mobile', or 'Tablet'

#### `get_os_name($user_agent)`
Detects operating system.

**Returns:** OS name (Windows, Mac, Linux, Android, iOS)

## Usage Examples

### Track a Custom Click

```javascript
// JavaScript
trackClick('button', null, 'https://example.com', 'Button Title');
```

### Get Visitor Stats in PHP

```php
// Get last 7 days stats
$stats = get_visitor_stats($conn, 7);

echo "Unique Visitors: " . $stats['total_unique_visitors'];
echo "Today's Visitors: " . $stats['today_visitors'];
```

### Get Top Pages

```php
$top_pages = get_top_pages($conn, 5);

while ($page = mysqli_fetch_assoc($top_pages)) {
    echo $page['page_title'] . ": " . $page['view_count'] . " views<br>";
}
```

## Dashboard Statistics

### Visitor Statistics Section

Shows 4 key metrics:

1. **Unique Visitors**
   - Total unique IPs in last 30 days
   - Today's visitor count

2. **Total Page Views**
   - All page views in last 30 days
   - Today's page views

3. **Total Clicks**
   - All tracked clicks in last 30 days
   - Today's clicks

4. **New Visitors Today**
   - First-time visitors today
   - Total visit count

### Visitor Insights Section

Shows detailed analytics:

1. **Top Pages**
   - Most visited pages
   - View count for each
   - Page titles and URLs

2. **Click Statistics**
   - Post clicks
   - Link clicks
   - Today's clicks
   - 30-day total

## Privacy & Security

### Data Collected
- IP addresses (for unique visitor identification)
- User agent strings (for browser/device detection)
- Page URLs and titles
- Click events
- Referrer URLs

### Privacy Considerations
- No personal information is collected
- No cookies are used for tracking
- IP addresses are used only for counting unique visitors
- Data is stored securely in your database

### GDPR Compliance
To be GDPR compliant, consider:
1. Adding a privacy policy mentioning visitor tracking
2. Providing opt-out mechanism
3. Anonymizing IP addresses (last octet)
4. Setting data retention policies

## Performance Optimization

### Database Indexes
All tables have proper indexes for fast queries:
- IP address lookups
- Date-based queries
- Visitor ID lookups

### Daily Stats Table
Aggregated statistics are stored in `daily_stats` for:
- Fast dashboard loading
- Historical data analysis
- Reduced query complexity

### Automatic Cleanup
Consider adding a cron job to clean old data:

```sql
-- Delete page views older than 90 days
DELETE FROM page_views WHERE viewed_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Delete click tracking older than 90 days
DELETE FROM click_tracking WHERE clicked_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

## Troubleshooting

### No visitors showing
- Check if database tables were created
- Verify `includes/track_visitor.php` is included
- Check PHP error logs
- Ensure database connection works

### Counts seem wrong
- Check if you're testing from admin panel (admin visits aren't tracked)
- Verify IP address detection works
- Check `visitors` table for entries

### Dashboard shows zeros
- Visit some pages as a regular user (not admin)
- Wait a few seconds for tracking to process
- Refresh dashboard
- Check database tables have data

## Advanced Features

### Custom Click Tracking

Add custom click tracking to any element:

```html
<a href="#" onclick="trackClick('link', null, this.href, 'Link Title'); return true;">
    Click Me
</a>
```

### Track Category Clicks

```javascript
document.querySelectorAll('.category-link').forEach(link => {
    link.addEventListener('click', function() {
        trackClick('category', null, this.href, this.textContent);
    });
});
```

### Export Statistics

Create a custom export page:

```php
$stats = get_visitor_stats($conn, 30);
$csv = "Metric,Value\n";
$csv .= "Unique Visitors," . $stats['total_unique_visitors'] . "\n";
$csv .= "Total Visits," . $stats['total_visits'] . "\n";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="visitor_stats.csv"');
echo $csv;
```

## Future Enhancements

Consider adding:
1. **Geographic location tracking** (using IP geolocation API)
2. **Real-time visitor counter** (WebSocket-based)
3. **Visitor heatmaps** (click heatmaps on pages)
4. **Conversion tracking** (track goals and conversions)
5. **A/B testing** (test different page versions)
6. **Visitor journey tracking** (path through site)
7. **Time on page tracking** (engagement metrics)
8. **Bounce rate calculation**
9. **Traffic source analysis** (organic, social, direct)
10. **Custom event tracking** (video plays, form submissions)

## Support

For issues or questions:
1. Check database tables exist and have data
2. Verify tracking code is included on pages
3. Check browser console for JavaScript errors
4. Review PHP error logs
5. Test with different browsers/devices

---

**Congratulations!** Your gossip site now has professional visitor tracking! 📊

Monitor your real visitors, page views, and clicks from the admin dashboard. 🎉
