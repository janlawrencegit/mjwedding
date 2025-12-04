# RSVP Multiple Guests Feature - Setup Guide

## Overview
The RSVP form now supports multiple guests per RSVP code with real-time validation on keypress.

## Features Implemented

### 1. **Database Updates**
- ✅ Added `allowed_guests` column to `rsvp_codes` table
- ✅ Created `rsvp_additional_guests` table for Guest 2, 3, 4, etc.
- ✅ Updated `rsvp` table to track total guest count

### 2. **Frontend Updates**
- ✅ Redesigned RSVP form with Primary Contact and Additional Guests sections
- ✅ Real-time RSVP code validation (validates 500ms after user stops typing)
- ✅ Dynamic "Add Guest" button with counter
- ✅ Age group selector (Adult/Child/Infant) for additional guests
- ✅ Remove guest functionality with smooth animations
- ✅ Responsive design for mobile devices

### 3. **Backend Updates**
- ✅ Created `api/validate_rsvp_code.php` for real-time code validation
- ✅ Updated `api/submit_rsvp.php` to handle multiple guests with transactions
- ✅ Proper error handling and validation

## Database Setup Instructions

### Step 1: Run SQL Updates
Open phpMyAdmin and run these SQL files in order:

1. **Add allowed_guests column:**
```bash
File: database_update_allowed_guests.sql
```

2. **Create additional_guests table:**
```bash
File: database_create_additional_guests.sql
```

### Step 2: Update Existing RSVP Codes
Set the allowed guests for each code:

```sql
-- Example: Update specific codes
UPDATE rsvp_codes SET allowed_guests = 4 WHERE code = 'MJWED-ABC123';
UPDATE rsvp_codes SET allowed_guests = 2 WHERE code = 'MJWED-XYZ789';

-- Or update all codes to allow 4 guests
UPDATE rsvp_codes SET allowed_guests = 4;
```

## How It Works

### For Users:

1. **Enter RSVP Code**
   - User types their RSVP code
   - After 500ms, code is validated automatically
   - Shows validation status with icon (✓ or ✗)

2. **Valid Code (Single Guest)**
   - Pre-fills name and email from database
   - Shows primary contact form only
   - No additional guest section

3. **Valid Code (Multiple Guests)**
   - Shows info: "This code allows up to X guests"
   - Displays "Additional Guests" section
   - "Add Guest" button shows counter (e.g., "Add Guest (1/3)")

4. **Adding Guests**
   - Click "Add Guest" button
   - New guest form appears with:
     - Full Name (required)
     - Age Group: Adult/Child/Infant (required)
     - Email (optional)
     - Phone (optional)
   - Each guest can be removed individually

5. **Submit**
   - All data is saved in database
   - Primary guest in `rsvp` table
   - Additional guests in `rsvp_additional_guests` table
   - RSVP code marked as used

### Database Structure:

**rsvp_codes table:**
```
code | guest_name | email | allowed_guests | is_used | rsvp_id
```

**rsvp table (Primary Guest):**
```
id | rsvp_code | guest_name | email | phone | attendance_status | number_of_guests | message
```

**rsvp_additional_guests table:**
```
id | rsvp_id | guest_name | age_group | email | phone | attendance_status
```

## Features Breakdown

### RSVP Code Validation
- **Trigger:** On keyup with 500ms debounce
- **Endpoint:** `api/validate_rsvp_code.php`
- **Checks:**
  - Code exists in database
  - Code not already used
  - Returns allowed_guests count
  - Pre-fills name and email

### Add/Remove Guests
- **Max Guests:** Based on `allowed_guests` from database
- **Animation:** Smooth fade in/out when adding/removing
- **Auto-numbering:** Updates guest numbers when one is removed
- **Button State:** Disabled when max reached

### Age Groups
- **Adult:** Default for all guests
- **Child:** For kids
- **Infant:** For babies (useful for seating/meal planning)

### Form Validation
- **Primary Contact:** Name, Email, Phone all required
- **Additional Guests:** Only name and age group required
- **RSVP Code:** Must be validated before submission

## Files Modified

### Frontend
1. `index.php` - Updated RSVP form HTML
2. `assets/css/style.css` - Added styles for guest entries, buttons, alerts
3. `assets/js/main.js` - Added validation and dynamic field functions

### Backend
1. `api/validate_rsvp_code.php` - NEW: Real-time validation endpoint
2. `api/submit_rsvp.php` - Updated to handle multiple guests

### Database
1. `database_update_allowed_guests.sql` - Adds allowed_guests column
2. `database_create_additional_guests.sql` - Creates additional guests table

## Testing Checklist

- [ ] Run both SQL files in phpMyAdmin
- [ ] Update at least one RSVP code to have `allowed_guests > 1`
- [ ] Clear browser cache
- [ ] Test RSVP code validation (should show validation after typing)
- [ ] Test with code allowing 1 guest (should not show Add Guest)
- [ ] Test with code allowing multiple guests
- [ ] Add and remove guests
- [ ] Submit form with multiple guests
- [ ] Verify data in `rsvp` and `rsvp_additional_guests` tables
- [ ] Verify RSVP code marked as used

## Admin View Considerations

**Note:** You may want to update the admin panel to show additional guests when viewing RSVPs.

Suggested query to get full RSVP with additional guests:
```sql
SELECT
    r.id,
    r.rsvp_code,
    r.guest_name as primary_guest,
    r.email,
    r.phone,
    r.number_of_guests,
    r.attendance_status,
    GROUP_CONCAT(
        CONCAT(ag.guest_name, ' (', ag.age_group, ')')
        SEPARATOR ', '
    ) as additional_guests
FROM rsvp r
LEFT JOIN rsvp_additional_guests ag ON r.id = ag.rsvp_id
GROUP BY r.id;
```

## Support

Kung may issues, check:
1. Browser console for JavaScript errors
2. Network tab for API call errors
3. PHP error logs for backend issues
4. Database structure matches the SQL files

---

**Developed with ❤️ by Jan Lawrence A. Salazar**
