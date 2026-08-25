SOUNDWAVE MUSIC WEBSITE
========================

Requirements:
- XAMPP (Apache + MySQL) or another PHP/MySQL server
- PHP 8+ recommended

INSTALLATION:
1. Copy the "music_share_website" folder into:
   C:\xampp\htdocs\

2. Start Apache and MySQL in XAMPP.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

4. Import database.sql.

5. Open:
   http://localhost/music_share_website/

ADMIN:
   http://localhost/music_share_website/admin/login.php

Default login:
   Username: admin
   Password: admin123

IMPORTANT:
Change the default admin login before putting the site online.
Only upload music that you own or have permission to distribute.
For production, add proper authentication, CSRF protection, rate limiting,
file MIME validation, HTTPS and stronger admin credentials.
