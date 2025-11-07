# Wedding Website Admin Panel - Setup Guide

## Quick Start

### 1. Import Admin Database Table

Run the SQL file to create the admin users table:

```sql
-- Run this in phpMyAdmin or MySQL command line:
SOURCE admin_setup.sql;
```

Or manually execute the SQL in `admin_setup.sql`

### 2. Default Login Credentials

```
URL: http://localhost/mjwedding/admin/login.php
Username: admin
Password: admin123
```

**IMPORTANT:** Change the default password after first login!

---

## Admin Panel Features

The admin panel allows you to manage all dynamic content on your wedding website:

### 📊 Dashboard
- View statistics (total RSVPs, attending guests, gallery images)
- Quick actions to navigate to different sections
- Recent RSVP responses

### 📝 Event Information
- Event title
- Event date
- Hero background image

### 👔 Dress Code/Attire
- Dress code type
- Description
- Icon selection

### 📍 Venue/Location
- Venue name
- Full address
- Directions
- Latitude/Longitude for map

### 🖼️ Gallery
- Upload multiple images
- Add captions
- Set display order
- Toggle visibility

### ⏰ Timeline/Schedule
- Add event times
- Event names and descriptions
- Icons for each event
- Display order

### 👥 Guest List
- Add guests to display on website
- Family names
- Toggle visibility
- Display order

### ✉️ RSVP Responses
- View all RSVP submissions
- Filter by attendance status
- Export to CSV
- Delete responses

---

## File Structure

```
mjwedding/
├── admin/
│   ├── css/
│   │   └── admin.css          # Admin panel styles
│   ├── js/
│   │   └── admin.js           # Admin panel JavaScript
│   ├── includes/
│   │   ├── header.php          # Common header
│   │   ├── sidebar.php         # Sidebar navigation
│   │   └── footer.php          # Common footer
│   ├── login.php               # Login page
│   ├── index.php               # Dashboard
│   ├── auth_check.php          # Authentication middleware
│   ├── event-info.php          # Event info management
│   ├── attire.php              # Attire management
│   ├── location.php            # Location management
│   ├── gallery.php             # Gallery management
│   ├── timeline.php            # Timeline management
│   ├── guests.php              # Guests management
│   └── rsvp.php                # RSVP management
├── api/
│   ├── login.php               # Login API
│   ├── logout.php              # Logout API
│   └── [CRUD endpoints]        # Create/Update/Delete endpoints
└── admin_setup.sql             # Admin table setup SQL

```

---

## Creating Additional Admin Management Pages

I've created the Event Info management page as an example. To create the remaining pages (RSVPs, Guests, Gallery, Timeline, Location, Attire), follow this pattern:

### Template Structure

```php
<?php
require_once 'auth_check.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch data
$query = "SELECT * FROM [table_name] ORDER BY id DESC";
$stmt = $db->query($query);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Page Title';
$active_page = 'page-slug';
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Your page content here -->
<div class="card">
    <div class="card-header">
        <h5>Page Title</h5>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            Add New
        </button>
    </div>
    <div class="card-body">
        <!-- Table or form goes here -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>
```

---

## Quick Pages to Create

### 1. RSVP Management (`admin/rsvp.php`)
- Display all RSVP responses in a DataTable
- Filter by status (Attending, Not Attending, Maybe)
- Export to CSV
- Delete individual responses

### 2. Guests Management (`admin/guests.php`)
- Add/Edit/Delete guests
- Toggle visibility
- Set display order
- Family name grouping

### 3. Gallery Management (`admin/gallery.php`)
- Upload images
- Add captions
- Reorder images (drag & drop or manual order)
- Toggle active/inactive
- Delete images

### 4. Timeline Management (`admin/timeline.php`)
- Add event times
- Event names and descriptions
- Select icons
- Set display order

### 5. Location Management (`admin/location.php`)
- Venue details
- Address information
- Coordinates for map
- Directions

### 6. Attire Management (`admin/attire.php`)
- Dress code
- Description
- Icon

---

## Security Features

1. **Session-based Authentication**
   - All admin pages check for valid session
   - 30-minute timeout for inactivity
   - Redirect to login if not authenticated

2. **Password Hashing**
   - Uses PHP's `password_hash()` with bcrypt
   - Passwords are never stored in plain text

3. **SQL Injection Protection**
   - All queries use prepared statements
   - Parameters are properly bound

4. **XSS Protection**
   - All output is escaped with `htmlspecialchars()`

---

## Changing Admin Password

### Method 1: Via phpMyAdmin
1. Go to phpMyAdmin
2. Select your database
3. Open `admin_users` table
4. Click "Edit" on your user
5. In the `password` field, select "Function" dropdown and choose `MD5` or generate a new hash

### Method 2: Generate New Hash
Run this PHP script to generate a new password hash:

```php
<?php
$new_password = 'your_new_password';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);
echo $hashed;
?>
```

Then update the database:

```sql
UPDATE admin_users
SET password = 'paste_the_generated_hash_here'
WHERE username = 'admin';
```

---

## Customization

### Changing Colors
Edit `admin/css/admin.css`:

```css
:root {
    --primary-color: #8B4513;    /* Change this */
    --secondary-color: #800020;   /* And this */
}
```

### Adding New Menu Items
Edit `admin/includes/sidebar.php`:

```php
<li class="<?php echo ($active_page ?? '') === 'new-page' ? 'active' : ''; ?>">
    <a href="new-page.php">
        <i class="fas fa-icon-name"></i>
        <span>New Page</span>
    </a>
</li>
```

---

## Troubleshooting

### Can't Login
1. Check database connection in `config/database.php`
2. Verify `admin_users` table exists
3. Ensure session is working (check `php.ini` session settings)

### Session Timeout Too Fast
Edit `admin/auth_check.php`:

```php
$timeout = 3600; // Change to 1 hour (in seconds)
```

### Images Not Uploading
1. Check PHP upload limits in `php.ini`:
   - `upload_max_filesize = 10M`
   - `post_max_size = 10M`
2. Ensure `uploads/` folder has write permissions
3. Check Apache/web server error logs

---

## Next Steps

1. **Run `admin_setup.sql`** to create admin users table
2. **Login** at `/admin/login.php` with default credentials
3. **Change the default password** immediately
4. **Update Event Information** with your wedding details
5. **Add your gallery photos, timeline, guests, etc.**

---

## Support & Development

### Created Files
- ✅ Admin login page with authentication
- ✅ Admin dashboard with statistics
- ✅ Sidebar navigation
- ✅ Event Info management (example)
- ✅ Admin CSS styles
- ✅ Admin JavaScript helpers
- ✅ Authentication middleware
- ✅ Login/Logout APIs

### To Complete
You can create the remaining management pages (RSVP, Guests, Gallery, Timeline, Location, Attire) using the Event Info page as a template. Each page follows the same pattern:

1. Include auth_check.php
2. Fetch data from database
3. Include header and sidebar
4. Display content/forms
5. Include footer

The admin panel structure is complete and ready to use!
