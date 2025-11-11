# Admin Management System

## Overview

Your gossip site now has a complete **Admin Management System** that allows you to:
- ✅ Add new admin users
- ✅ View all admin users
- ✅ Reset admin passwords
- ✅ Activate/Suspend admin accounts
- ✅ Delete admin accounts
- ✅ Protect your own account from accidental changes

## Features

### 1. Add New Admins
- Create multiple admin accounts
- Set username, email, full name, and password
- Automatic password hashing for security
- Email and username uniqueness validation
- Minimum password length requirement (6 characters)

### 2. View All Admins
- See all admin users in a table
- View admin details (username, email, full name)
- See account status (Active/Suspended)
- View last login time
- See account creation date
- Identify your own account with "You" badge

### 3. Reset Passwords
- Reset any admin's password
- Minimum 6 characters required
- Secure password hashing
- Easy modal-based interface

### 4. Activate/Suspend Admins
- Suspend admin accounts (prevents login)
- Reactivate suspended accounts
- Cannot suspend your own account (safety feature)

### 5. Delete Admins
- Permanently delete admin accounts
- Cannot delete your own account (safety feature)
- Confirmation prompt before deletion

## Access the Admin Management

### URL
```
http://localhost/gossip1/admin/manage_admins.php
```

### Navigation
1. Login to admin panel
2. Click **"Manage Admins"** in the sidebar
3. Or go directly to the URL above

## How to Add a New Admin

### Step 1: Open Add Admin Modal
1. Go to **Manage Admins** page
2. Click the **"Add New Admin"** button (top right)

### Step 2: Fill in Details
- **Username** * (required) - Unique username
- **Email** * (required) - Valid email address
- **Full Name** - Admin's full name (optional)
- **Password** * (required) - Minimum 6 characters

### Step 3: Create Admin
1. Click **"Create Admin"** button
2. Success message will appear
3. New admin appears in the list
4. New admin can now login immediately

## How to Reset an Admin Password

### Step 1: Find the Admin
1. Go to **Manage Admins** page
2. Locate the admin in the table

### Step 2: Open Reset Modal
1. Click the **yellow key icon** (🔑) in Actions column
2. Reset Password modal opens

### Step 3: Set New Password
1. Enter new password (minimum 6 characters)
2. Click **"Reset Password"**
3. Success message confirms reset
4. Admin can now login with new password

## How to Suspend/Activate an Admin

### Suspend an Admin
1. Go to **Manage Admins** page
2. Find the admin to suspend
3. Click the **gray ban icon** (🚫) in Actions column
4. Confirm the action
5. Admin status changes to "Suspended"
6. Suspended admin cannot login

### Activate an Admin
1. Find the suspended admin
2. Click the **green check icon** (✓) in Actions column
3. Admin status changes to "Active"
4. Admin can now login again

**Note:** You cannot suspend your own account!

## How to Delete an Admin

### Step 1: Locate Admin
1. Go to **Manage Admins** page
2. Find the admin to delete

### Step 2: Delete
1. Click the **red trash icon** (🗑️) in Actions column
2. Confirm deletion (this cannot be undone!)
3. Admin is permanently removed

**Note:** You cannot delete your own account!

## Safety Features

### Self-Protection
The system prevents you from:
- ❌ Suspending your own account
- ❌ Deleting your own account
- ✅ You can reset your own password

### Account Identification
- Your account is marked with a **"You"** badge
- Actions that affect your account are disabled
- Clear visual indicators

### Validation
- Username must be unique
- Email must be unique and valid
- Password must be at least 6 characters
- All required fields must be filled

## Admin Table Columns

### ID
- Unique admin user ID
- Auto-incremented number

### Username
- Admin's login username
- Shows "You" badge for your account
- Unique across all users

### Email
- Admin's email address
- Unique across all users
- Used for notifications

### Full Name
- Admin's full name
- Optional field
- For display purposes

### Status
- **Active** (Green badge) - Can login
- **Suspended** (Red badge) - Cannot login

### Last Login
- Shows when admin last logged in
- Displays "Never" if never logged in
- Shows relative time (e.g., "2 hours ago")

### Created
- Date when admin account was created
- Format: "Nov 11, 2025"

### Actions
- 🔑 **Reset Password** (Yellow button)
- 🚫 **Suspend** (Gray button) - For active admins
- ✓ **Activate** (Green button) - For suspended admins
- 🗑️ **Delete** (Red button) - Permanent deletion

## Security Best Practices

### Strong Passwords
- Use minimum 8 characters (system requires 6)
- Include uppercase, lowercase, numbers, symbols
- Don't use common words or patterns
- Change passwords regularly

### Admin Account Management
- Only create admin accounts for trusted users
- Remove admin access when no longer needed
- Suspend accounts instead of deleting (for audit trail)
- Regularly review admin list

### Password Resets
- Reset passwords if compromised
- Use secure communication to share new passwords
- Require admins to change password after reset

### Account Monitoring
- Check "Last Login" regularly
- Investigate suspicious login times
- Suspend accounts showing unusual activity

## Troubleshooting

### "Username or email already exists"
**Solution:** Choose a different username or email. Each must be unique.

### "Password must be at least 6 characters"
**Solution:** Enter a longer password. Recommended: 8+ characters.

### "You cannot suspend your own account"
**Solution:** This is a safety feature. Ask another admin to suspend your account if needed.

### "You cannot delete your own account"
**Solution:** This is a safety feature. Ask another admin to delete your account if needed.

### Admin not appearing in list
**Solution:** 
1. Refresh the page
2. Check if user has `role = 'admin'` in database
3. Verify database connection

### Cannot reset password
**Solution:**
1. Check if password meets minimum length (6 characters)
2. Verify you have permission
3. Check database connection

## Database Structure

### Users Table (Admin Fields)
```sql
- id (Primary Key)
- username (Unique)
- email (Unique)
- password (Hashed)
- full_name
- role = 'admin'
- status ('active' or 'suspended')
- email_verified
- last_login
- created_at
- updated_at
```

## SQL Queries

### View All Admins
```sql
SELECT * FROM users WHERE role = 'admin' ORDER BY created_at DESC;
```

### Count Admins
```sql
SELECT COUNT(*) as admin_count FROM users WHERE role = 'admin';
```

### Find Active Admins
```sql
SELECT * FROM users WHERE role = 'admin' AND status = 'active';
```

### Find Suspended Admins
```sql
SELECT * FROM users WHERE role = 'admin' AND status = 'suspended';
```

## Tips & Best Practices

### 1. Create a Backup Admin
Always have at least 2 active admin accounts in case:
- You forget your password
- Your account gets locked
- You need to suspend your own account

### 2. Use Descriptive Full Names
Fill in the "Full Name" field to easily identify admins:
- "John Doe - Tech Lead"
- "Jane Smith - Content Manager"

### 3. Regular Audits
Periodically review:
- Who has admin access
- When they last logged in
- If they still need access

### 4. Suspend Instead of Delete
When removing admin access:
- Suspend first (reversible)
- Delete only if permanent (irreversible)
- Keeps audit trail

### 5. Document Admin Changes
Keep a log of:
- When admins are added
- Who added them
- Why they were added
- When access was removed

## Features Summary

| Feature | Description | Safety |
|---------|-------------|--------|
| Add Admin | Create new admin accounts | Username/email validation |
| View Admins | See all admin users | Read-only view |
| Reset Password | Change admin passwords | 6+ character requirement |
| Suspend | Disable admin login | Cannot suspend self |
| Activate | Enable admin login | Reversible action |
| Delete | Remove admin permanently | Cannot delete self |

## Page Layout

### Top Section
- Page title: "Manage Admins"
- "Add New Admin" button
- Success/error messages

### Main Section
- Table with all admins
- Sortable columns
- Action buttons per admin
- Status badges

### Modals
- Add Admin Modal
- Reset Password Modals (one per admin)

## Access Control

### Who Can Access
- Only users with `role = 'admin'`
- Must be logged into admin panel
- Active admin accounts only

### Permissions
All admins have equal permissions:
- ✅ Can add new admins
- ✅ Can reset any admin password
- ✅ Can suspend other admins
- ✅ Can delete other admins
- ❌ Cannot suspend/delete self

## Future Enhancements

Consider adding:
1. **Admin roles** (Super Admin, Admin, Moderator)
2. **Permission levels** (different access rights)
3. **Activity logs** (track admin actions)
4. **Email notifications** (password resets, new admins)
5. **Two-factor authentication** (extra security)
6. **Session management** (view active sessions)
7. **Bulk actions** (suspend/activate multiple)
8. **Admin groups** (organize by department)

---

**Congratulations!** You can now manage multiple admin users for your gossip site! 🎉

**Quick Access:** `http://localhost/gossip1/admin/manage_admins.php`
