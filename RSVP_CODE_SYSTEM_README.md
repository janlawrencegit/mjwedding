# RSVP Code Verification System

## 🎯 Overview
Implemented a secure RSVP system with unique codes for invited guests only. Each guest gets a unique code printed on their invitation card.

## ✅ What Was Implemented

### 1. Database Setup
- **File**: `database_updates_rsvp_codes.sql`
- Created `rsvp_codes` table to store unique codes
- Added `rsvp_code` column to existing `rsvp` table
- Includes tracking for used/unused codes

### 2. Frontend Form (User-facing)
- **File**: `index.php`
- Added RSVP Code input field (required)
- Auto-uppercase and formatted input
- Help text to guide users

### 3. API Validation
- **File**: `api/submit_rsvp.php`
- Validates RSVP code before accepting submission
- Checks if code exists and is unused
- Marks code as used after successful RSVP
- Uses database transactions for data integrity

### 4. JavaScript Integration
- **File**: `assets/js/main.js`
- Sends RSVP code with form submission
- Auto-converts code to uppercase

### 5. Admin Panel - Code Management
- **File**: `admin/rsvp_codes.php`
- **Features**:
  - View all generated codes with status
  - Generate single code for one guest
  - Generate bulk codes from list
  - Export codes to CSV
  - Delete unused codes
  - Statistics dashboard (total, used, unused)

### 6. Supporting APIs
- **`api/generate_rsvp_codes.php`** - Generate codes (single/bulk)
- **`api/export_rsvp_codes.php`** - Export codes to CSV
- **`api/delete_rsvp_code.php`** - Delete unused codes

## 📋 Installation Steps

### Step 1: Run Database Migration
```bash
# In phpMyAdmin or MySQL command line:
mysql -u root -p wedding_db < database_updates_rsvp_codes.sql
```

Or execute the SQL manually:
1. Open phpMyAdmin
2. Select your database
3. Go to SQL tab
4. Copy and paste contents of `database_updates_rsvp_codes.sql`
5. Click "Go"

### Step 2: Access Admin Panel
1. Login to admin panel: `http://localhost/mjwedding/admin/`
2. Click "RSVP Codes" in sidebar
3. Generate codes for your guests

## 🎫 How to Use

### For Administrators:

#### Generate Single Code:
1. Go to Admin > RSVP Codes
2. Click "Generate Single Code"
3. Enter guest name and optional email
4. Code will be generated (format: GUEST-ABC123)

#### Generate Bulk Codes:
1. Click "Generate Bulk Codes"
2. Enter guests in format:
   ```
   John Doe, john@example.com
   Jane Smith
   Bob Johnson, bob@example.com
   ```
3. Codes will be generated for all guests

#### Export Codes:
- Click "Export All Codes to CSV"
- Use this file to print on invitation cards

### For Guests:
1. Guest receives invitation with unique code (e.g., GUEST-ABC123)
2. Visit wedding website
3. Go to RSVP section
4. Enter code in "RSVP Code" field
5. Fill out remaining form
6. Submit

## 🔒 Security Features

### Validation:
- ✅ Code must exist in database
- ✅ Code must not be already used
- ✅ Code is verified before accepting RSVP
- ✅ Transaction-based updates (prevents race conditions)

### Protection:
- ❌ No RSVP submission without valid code
- ❌ Each code can only be used once
- ❌ Cannot delete used codes
- ✅ Admin-only access to code generation

## 📊 Code Format
- **Pattern**: `GUEST-XXXYYY`
  - GUEST = Prefix
  - XXX = 3 random letters (A-Z)
  - YYY = 3 random numbers (0-9)
- **Example**: GUEST-ABC123, GUEST-XYZ789

## 🎨 User Experience
- Code input is auto-uppercase
- Helpful hint text shows where to find code
- Clear error messages:
  - "Invalid RSVP code" - Code doesn't exist
  - "Code already used" - Code was already submitted
  - "Contact us if you need to update" - For support

## 📁 Files Modified/Created

### Created:
- `database_updates_rsvp_codes.sql`
- `admin/rsvp_codes.php`
- `api/generate_rsvp_codes.php`
- `api/export_rsvp_codes.php`
- `api/delete_rsvp_code.php`
- `RSVP_CODE_SYSTEM_README.md`

### Modified:
- `index.php` - Added code field
- `api/submit_rsvp.php` - Added validation
- `assets/js/main.js` - Added code to form data
- `admin/includes/sidebar.php` - Added menu link

## 🚀 Next Steps (Optional Enhancements)

1. **Allow Code Updates**: Let guests update RSVP with same code
2. **Email Notifications**: Send code via email
3. **QR Codes**: Generate QR codes on invitations
4. **Pre-fill Name**: Auto-fill guest name based on code
5. **Plus-ones**: Allow guests to specify +1 with same code
6. **Expiration**: Add code expiration dates

## 🐛 Troubleshooting

### "Code already exists" error when generating:
- System will retry 10 times with different codes
- If still fails, uses uniqid() as fallback

### Guest can't find their code:
- Export CSV and search by guest name
- Regenerate if needed (if unused)

### Code not working:
- Check if code was already used in admin panel
- Verify code was entered correctly (case-insensitive)

## 📞 Support
For issues or questions about the RSVP code system, contact the admin or developer.

---

**Implementation Date**: <?php echo date('Y-m-d'); ?>
**Status**: ✅ Complete and Ready for Production
