# Vila Hotel Management System

## Project Overview

This project merges two hotel management systems:
- **MELIOW-1.0.0**: Modern Bootstrap 5 HTML template with beautiful design
- **VILLA-ADRL**: Full-featured PHP hotel management system with MySQL database

## Features

✅ **Modern Design**: Bootstrap 5 template from MELIOW
✅ **Full Backend**: Complete PHP functionality from VILLA-ADRL
✅ **Database-Driven Images**: All room photos come from `room_photos` table
✅ **User Roles**: Admin, Receptionist, Housekeeper, User
✅ **Room Management**: Upload photos, manage bookings, availability checking
✅ **Responsive Design**: Mobile-friendly interface

## Structure

```
Vila/
├── admin/              # Admin panel (from VILLA-ADRL)
├── api/                # API endpoints
├── assets/
│   ├── css/           # MELIOW + VILLA-ADRL styles
│   ├── js/            # JavaScript files
│   └── images/
│       ├── hotel/     # Static hotel images (MELIOW)
│       └── rooms/
│           └── uploads/  # Room photos uploaded by admin
├── config/            # Database & configuration
├── includes/          # Header, footer, functions
│   ├── header.php     # MELIOW navbar + PHP
│   ├── footer.php     # MELIOW footer + PHP
│   ├── svg-icons.php  # SVG symbols
│   └── functions.php  # Helper functions
├── user/              # User dashboard
├── receptionist/      # Receptionist panel
├── housekeeper/       # Housekeeper panel
├── index.php          # Homepage (MELIOW design + PHP)
├── rooms.php          # Rooms listing (database-driven)
├── login.php
├── register.php
└── contact.php
```

## Database Structure

The system uses the existing VILLA-ADRL database structure with 8 tables:
- `users` - User accounts
- `rooms` - Room information
- `room_photos` - Room images (CRITICAL: All images come from here)
- `reservations` - Booking records
- `room_status` - Room availability status
- And more...

## Room Photos

**IMPORTANT**: All room images are stored in the database:
- Table: `room_photos`
- Upload path: `assets/images/rooms/uploads/`
- Fallback: `assets/images/rooms/default.jpg` if no photos exist
- Admin can upload multiple photos per room via admin panel

## Setup Instructions

1. **Database Setup**:
   - Import the database from VILLA-ADRL
   - Update `config/database.php` with your credentials

2. **Configuration**:
   - Update `config/config.php` with your site URL
   - Set correct paths in all files

3. **File Permissions**:
   - Ensure `assets/images/rooms/uploads/` is writable (chmod 755)

4. **Web Server**:
   - Point your web server to the `Vila/` directory
   - Ensure PHP 7.4+ and MySQL 8.0+

## Key Files

- `includes/header.php` - Navigation with login/logout
- `includes/footer.php` - Footer with scripts
- `index.php` - Homepage with booking form
- `rooms.php` - Room listing with filters
- `admin/rooms.php` - Admin room management with photo upload

## Notes

- All room images MUST come from `room_photos` table
- No hardcoded room images in templates
- Placeholder image used if no photos exist
- Maintains full VILLA-ADRL functionality
- Uses MELIOW Bootstrap 5 design

## Credits

- Design: MELIOW Template
- Backend: VILLA-ADRL System
- Merged by: AI Assistant




