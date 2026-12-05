<<<<<<< HEAD
# Avsarmarg Student Career Platform

A responsive PHP + MySQL starter website with:
- Public landing page and challenge information
- Student registration and login
- Student dashboard
- Performance reports (reads from the `reports` table)
- Internship and student benefits page
- Student profile editing
- Responsive navigation, FAQ accordion and mobile layout

## Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Apache (XAMPP, LAMPP or similar)
- PDO MySQL PHP extension

## Local setup (Ubuntu XAMPP)
1. Extract `avsarmarg_platform.zip`.
2. Copy the `avsarmarg_platform` folder into `/opt/lampp/htdocs/`.
3. Start Apache and MySQL from XAMPP.
4. Open phpMyAdmin: `http://localhost/phpmyadmin`
5. Import `database/avsarmarg.sql`.
6. Check `config/config.php` and update DB_HOST, DB_NAME, DB_USER and DB_PASS if needed.
7. Open `http://localhost/avsarmarg_platform/`.

## First use
- Select **Join as student** and create an account.
- Login to see the student dashboard.
- Profile details can be edited from the dashboard.
- Reports appear when an administrator or assessment system inserts reviewed records into the `reports` table.

## Important notes before production
- This is a functional starter, not a complete assessment engine or admin panel.
- No real challenge registration, question engine, certificate generation, internship matching or email notifications are connected yet.
- Configure HTTPS, strong database credentials, backups, rate limiting, email verification and production error logging before deployment.
- Change the database credentials in `config/config.php`.
- The challenge date and content are editable in `index.php` and `dashboard.php`.
=======
# Intership
>>>>>>> f98be1961f58aa8cc4bb774d61f5812e884da815
