# Green Sylhet – Tree Plantation Management System

A university Web Technologies course project built with **HTML5, CSS3, Bootstrap 5, Core PHP, and MySQL**.

## Quick Start (XAMPP)

1. Start **Apache** and **MySQL** in XAMPP
2. Import `database/green_sylhet.sql` in phpMyAdmin
3. Open `http://localhost/Green%20Sylhet/setup/generate_passwords.php`
4. Visit `http://localhost/Green%20Sylhet/`

## Login Credentials

| Role  | Email                 | Password   |
|-------|-----------------------|------------|
| Admin | admin@greensylhet.com | Admin@1234 |
| User  | karim@email.com       | User@1234  |
| User  | sadia@email.com       | User@1234  |

## Features

- User registration with email verification
- Login with Remember Me (30 days)
- Forgot / Reset password
- Dashboard with stats and activity timeline
- Log trees with image upload
- Plantation requests
- Profile CRUD + account deletion
- Activity & login history
- Admin panel (approve trees, manage users)
- Dark / Light mode toggle

## Documentation

- [Setup Instructions](docs/SETUP.md)
- [Project Report](docs/PROJECT_REPORT.md)
- [5-Minute Demo Script](docs/DEMO_SCRIPT.md)

## Folder Structure

```
Green Sylhet/
├── index.php
├── assets/css/style.css
├── assets/js/script.js
├── includes/          (config, header, footer, mailer)
├── auth/              (register, login, verify, reset)
├── dashboard/         (user pages)
├── admin/             (admin panel)
├── database/          (SQL file)
├── uploads/           (profile & tree images)
└── docs/              (report, setup, demo)
```

## Tech Stack

- Frontend: HTML5, CSS3, Bootstrap 5, Vanilla JS
- Backend: Core PHP (no framework)
- Database: MySQL with PDO
- Email: PHPMailer (SMTP)
- Server: XAMPP

**No payment/donation features included.**
