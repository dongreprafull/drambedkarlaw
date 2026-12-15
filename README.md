# Dr. Ambedkar College of Law — Website

A modern, full-service PHP/MySQL website for Dr. Ambedkar College of Law, replacing
the legacy site at drambedkarcollegeoflaw.org, with a complete custom admin panel.

## Stack
- PHP 8 (plain PHP, PDO/MySQL — no framework, matches existing hosting setup)
- MySQL
- Bootstrap 5 + Font Awesome (via CDN)
- Google Fonts: Merriweather (headings) + Poppins (body)

## Project structure
```
/                     Public frontend (index.php, about.php, courses.php, ...)
/admin                Admin panel (dashboard + CRUD for every module)
/config/db.php        Database connection settings
/includes             Shared header/footer/functions for the frontend
/admin/includes       Shared header/footer/auth for the admin panel
/database/schema.sql  Full database schema + seed data
/uploads              Uploaded images/files (gallery, news, faculty, courses, downloads, pages)
```

## Local / Hostinger setup
1. Create a MySQL database in Hostinger hPanel (Databases → MySQL Databases).
2. Import `database/schema.sql` via phpMyAdmin — this creates all tables and
   seeds a default admin user, courses, pages, services, and FAQs.
3. Edit `config/db.php` with your Hostinger DB host/name/user/password.
4. Default admin login: **username:** `admin` **password:** `Admin@123`
   (change this immediately from Admin Manage after first login).
5. Once your domain is connected in Hostinger, optionally set `SITE_URL` in
   `config/db.php` — otherwise the site works fine with relative paths.
6. Visit `/admin/login.php` to manage the site.

## Admin panel modules
Dashboard · Admin Manage · Users Manage · Newsletter Manage · Pages (dynamic
CMS pages: Mission & Vision, Chairman's Desk, NAAC pages, Infrastructure,
Student Corner, etc.) · Blogs/News · Notices · Events · Courses · Faculty ·
Admission Enquiries · Image Gallery · Downloads · Brand Logos · Services ·
Faq · Contact Messages · Settings.

## Notes
- All uploaded files are stored under `/uploads/<module>/`.
- Frontend menu structure mirrors the original site's menu (About, Academic,
  NAAC, Infrastructure, Library, Student Corner, Contact) plus a dedicated
  News section.
- Replace placeholder images in `/assets/images/` (logo.png, favicon.png,
  hero-campus.jpg, about-campus.jpg) with real college photos/logo.

Developed by [Praswebart](https://praswebart.com).
