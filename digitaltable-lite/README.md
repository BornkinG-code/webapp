# DigitalTable Lite

A lightweight mobile-first restaurant ordering + billing app built with PHP, MySQL, HTML/CSS/JS.

## Features
- Admin authentication (session-based)
- Category, item, and table management with QR link generation
- Customer QR menu, cart, and order placement
- Live order screen with AJAX polling + notification sound for new order
- Accept/reject orders, print KOT
- Billing with GST and payment mode
- Analytics with date filters
- Thermal-friendly print templates for KOT and final bill

## Folder Structure
- `admin/` admin panel pages
- `customer/` customer mobile ordering pages
- `ajax/` live polling and status update endpoints
- `includes/` config, DB, auth, helpers
- `assets/css`, `assets/js`, `assets/uploads`, `assets/qr`, `assets/sounds`
- `database.sql`

## Setup
1. Create DB and import `database.sql`.
2. Update DB credentials in `includes/config.php`.
3. Put folder on shared hosting (`public_html/digitaltable-lite`).
4. Ensure write permission for:
   - `assets/uploads`
   - `assets/qr`
5. Login: `admin` / `admin123`

## Shared Hosting Deployment (cPanel/Hostinger)
1. Upload folder via File Manager or FTP.
2. Create MySQL DB/user and assign privileges.
3. Import `database.sql` from phpMyAdmin.
4. Edit `includes/config.php` credentials + `BASE_URL`.
5. Open `/digitaltable-lite/admin/login.php`.

## Notes
- This project uses prepared statements (PDO).
- Live updates are done with lightweight AJAX polling.
- No Node.js, no React, no heavy framework.
