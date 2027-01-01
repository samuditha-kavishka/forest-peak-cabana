# Forest Peak Cabana

## Resort Booking Management System

A PHP and MySQL-based luxury resort website featuring guest reservations, account management, and separate administrator and staff management portals.

![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?logo=javascript&logoColor=black)
![GitHub](https://img.shields.io/badge/GitHub-Ready-181717?logo=github&logoColor=white)

---

## Table of Contents

- [Overview](#overview)
- [Screenshots](#screenshots)
- [Features](#features)
  - [Public Website](#a-public-website)
  - [Guest Management](#b-guest-management)
  - [Booking Management](#c-booking-management)
  - [Administrator Portal](#d-administrator-portal)
  - [Staff Portal](#e-staff-portal)
- [Technology Stack](#technology-stack)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Local Installation](#local-installation)
- [Database Configuration](#database-configuration)
- [Create the First Administrator](#create-the-first-administrator)
- [Application Pages](#application-pages)
- [Testing and Verification](#testing-and-verification)
- [Security](#security)
- [Future Improvements](#future-improvements)
- [Author](#author)

---

## Overview

Forest Peak Cabana is a resort booking and operations management system developed for a luxury cabana resort. It combines a public-facing resort website, guest reservation functionality, and internal hotel management operations into one PHP application backed by MySQL.

Guests can explore resort information, browse rooms and facilities, make reservations, and manage their accounts with access to booking history.

Administrators use a dedicated management portal to oversee rooms, bookings, inquiries, payments, staff, and resort content.

Staff members use a separate portal to handle daily booking operations, room management tasks, and guest services.

The system is designed with responsive layouts to provide a convenient experience across desktop and mobile devices.

---

## Screenshots

Screenshots below show the current application interface.

### Homepage

![Forest Peak Cabana Homepage](cabana-hotel/screenshots/homepage.png)

### Rooms and Cabanas

![Rooms and Cabanas Listing](cabana-hotel/screenshots/rooms%20and%20cabanas.png)

### Booking Page

![Guest Booking Page](cabana-hotel/screenshots/booking%20page.png)

### Administrator Dashboard

![Administrator Dashboard](cabana-hotel/screenshots/administrator%20dashboard.png)

### Staff Dashboard

![Staff Dashboard](cabana-hotel/screenshots/staff%20dashboard.png)

---

## Features

### A. Public Website

- Resort information and about page.
- Room and cabana listings with room details.
- Facilities and resort gallery.
- Restaurant information.
- Guest reviews.
- Contact and inquiry form.
- Responsive website layout.

### B. Guest Management

- Guest registration and authentication.
- Guest account management.
- Booking history for authenticated guests.
- Guest information management.

### C. Booking Management

- Room availability checking for requested dates.
- Reservation creation with guest and stay details.
- Automatic booking price calculation.
- Resort fee and tax calculations.
- Date-overlap and room-capacity validation.
- Booking confirmation page.
- Reservation records.
- Related guest, payment, and notification records.

**Payment Note:** Payments are recorded as pay-at-property. An online payment gateway is not currently implemented.

### D. Administrator Portal

- Administrator login and authentication.
- Dashboard overview and resort statistics.
- Room and cabana inventory management.
- Room availability and maintenance status management.
- Booking management and status updates.
- Guest inquiries and booking records.
- Payment status management.
- Staff account management.
- Facilities management.
- Gallery management.
- Guest review management.
- Newsletter subscriber management.
- Notifications.
- Administrator profile and account settings.
- Password management.

### E. Staff Portal

- Separate staff login.
- Dedicated staff dashboard.
- Booking-related operational tasks.
- Booking status updates.
- Room availability management.
- Room maintenance status updates.
- Guest service request handling.
- Staff profile management.
- Password management.

---

## Technology Stack

| Technology | Usage |
|---|---|
| PHP 8.0+ | Server-side application and request handling |
| MySQL 8.0 / MariaDB | Relational database management |
| PHP PDO | Database connections and parameterized queries |
| HTML5 | Website structure and forms |
| CSS3 | Styling and responsive layouts |
| Vanilla JavaScript | Client-side interactions |
| XAMPP | Local PHP and MySQL development environment |
| Git | Version control |
| GitHub | Source code hosting |

There are no Composer or npm packages required.

Google Fonts and Material Symbols are loaded from Google Fonts when an internet connection is available.

---

## Project Structure

```text
cabana-hotel/
│
├── admin/
│   ├── assets/
│   ├── partials/
│   ├── actions.php
│   ├── auth.php
│   ├── dashboard.php
│   ├── index.php
│   ├── login.php
│   └── logout.php
│
├── api/
│   ├── booking.php
│   ├── contact.php
│   └── newsletter.php
│
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
│
├── backend/
│   ├── auth/
│   └── config/
│
├── database/
│   └── forest_peak_cabana.sql
│
├── data/
│
├── includes/
│   ├── admin_auth.php
│   └── staff_auth.php
│
├── pages/
│   ├── 404.php
│   ├── about.php
│   ├── account.php
│   ├── booking.php
│   ├── contact.php
│   ├── facilities.php
│   ├── gallery.php
│   ├── home.php
│   ├── restaurant.php
│   ├── reviews.php
│   ├── room.php
│   └── rooms.php
│
├── partials/
│
├── staff/
│   ├── actions.php
│   ├── dashboard.php
│   ├── login.php
│   └── logout.php
│
├── config.php
├── database.sql
├── index.php
└── README.md
```

---

## Requirements

Before running the project, make sure you have:

- Windows with XAMPP or another compatible PHP and MySQL environment.
- PHP 8.0 or later.
- MySQL 8.0 or a compatible MariaDB version.
- PHP PDO MySQL extension (`pdo_mysql`) enabled.
- Git (optional, for cloning and version control).

---

## Local Installation

This project uses PHP's built-in development server to run the website at `127.0.0.1:8093` and XAMPP's MySQL server for database operations.

**Apache is not required for this setup.**

### Step 1: Install XAMPP

Install XAMPP with PHP and MySQL.

### Step 2: Place the Project

Put or clone the project inside:

```text
C:\xampp\htdocs\Web code\cabana-hotel
```

### Step 3: Start MySQL

Open the XAMPP Control Panel and start **MySQL**.

### Step 4: Verify PHP PDO MySQL Extension

Open PowerShell and execute:

```powershell
C:\xampp\php\php.exe -m | Select-String pdo_mysql
```

The command should display:

```text
pdo_mysql
```

If it does not appear, enable the extension in the PHP configuration used by XAMPP.

### Step 5: Start the PHP Development Server

Open PowerShell and execute:

```powershell
Set-Location "C:\xampp\htdocs\Web code\cabana-hotel"

C:\xampp\php\php.exe -S 127.0.0.1:8093 -t .
```

Keep the PowerShell window open while using the website.

To stop the development server, press:

```text
Ctrl + C
```

If port `8093` is already in use, stop the other process or choose another available port.

### Step 6: Open the Website

Open your browser and visit:

```text
http://127.0.0.1:8093/
```

On the first application request, `config.php` creates the configured database and required tables, applies supported schema updates, and inserts sample rooms and public content when the relevant tables are empty.

The configured MySQL account must have permission to create databases and tables and apply schema updates.

---

## Database Configuration

The application reads the following environment variables:

| Variable | Default | Description |
|---|---|---|
| `CABANA_DB_HOST` | `127.0.0.1` | MySQL server host |
| `CABANA_DB_PORT` | `3306` | MySQL server port |
| `CABANA_DB_NAME` | `forest_peak_cabana` | Database name |
| `CABANA_DB_USER` | `root` | MySQL username |
| `CABANA_DB_PASSWORD` | Empty | MySQL password |

### Default XAMPP Configuration

The default configuration works only if the local MySQL `root` account has no password.

This is intended for local development only.

For another database account or server, configure the environment variables in the same PowerShell window before starting the PHP server.

Do not commit database passwords or other sensitive credentials to GitHub.

### Database SQL Files

The project contains two SQL schema snapshots:

- `database.sql`
- `database/forest_peak_cabana.sql`

Normal local setup uses the schema creation and migration logic in `config.php`.

**Do not import both SQL snapshots on top of each other.**

---

## Create the First Administrator

The application does not automatically create a default administrator or staff login.

Follow these steps to create the first administrator account.

### Step 1: Start the Website

Start the PHP development server and open the website once.

This allows the application to create the configured database and the required `admins` table.

### Step 2: Generate a Password Hash

Open another PowerShell window and execute:

```powershell
C:\xampp\php\php.exe -r "echo password_hash('REPLACE_WITH_A_STRONG_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Replace `REPLACE_WITH_A_STRONG_PASSWORD` with a strong password of your choice.

Copy the generated password hash.

### Step 3: Create the Administrator Account

Open phpMyAdmin and select the configured database.

Execute the following SQL after replacing the example email and password hash:

```sql
INSERT INTO admins (username, email, password_hash, role, is_active)
VALUES (
    'admin',
    'owner@example.com',
    'PASTE_THE_GENERATED_HASH_HERE',
    'admin',
    1
);
```

### Step 4: Access the Admin Login

Open:

```text
http://127.0.0.1:8093/admin/login.php
```

Sign in using the administrator email or username and the original password used to generate the hash.

Staff accounts can be created through the administrator's Staff Management section.

**Security Note:** Never commit real passwords, generated password hashes, or private credentials to a public repository.

---

## Application Pages

The following URLs are available when running the project locally.

| Page | Local Development URL |
|---|---|
| Public Homepage | `http://127.0.0.1:8093/` |
| Rooms and Cabanas | `http://127.0.0.1:8093/?page=rooms` |
| Guest Account | `http://127.0.0.1:8093/?page=account` |
| Administrator Login | `http://127.0.0.1:8093/admin/login.php` |
| Administrator Dashboard | `http://127.0.0.1:8093/admin/dashboard.php` |
| Staff Login | `http://127.0.0.1:8093/staff/login.php` |
| Staff Dashboard | `http://127.0.0.1:8093/staff/dashboard.php` |

---

## Testing and Verification

The project does not currently include a dedicated automated test runner.

The following checks can be performed locally.

### PHP Syntax Validation

Open PowerShell from the project directory and execute:

```powershell
Get-ChildItem . -Recurse -Filter *.php |
    ForEach-Object {
        C:\xampp\php\php.exe -l $_.FullName
    }
```

Each PHP file should report:

```text
No syntax errors detected
```

### Database Connection Check

With XAMPP MySQL running, execute:

```powershell
C:\xampp\php\php.exe -r "require 'config.php'; db()->query('SELECT 1'); echo 'Database connection OK', PHP_EOL;"
```

This loads the application configuration and checks the database connection.

Make sure the configured MySQL account has the required database permissions.

### Manual Browser Testing

With the PHP development server running, perform the following checks:

1. **Public Pages:** Open the homepage and navigate through rooms, room details, facilities, gallery, restaurant, reviews, contact, and account pages.

2. **Booking Flow:** Select a room, enter valid future dates and guest information within the room capacity, submit a reservation, and verify the confirmation.

3. **Booking Conflict:** Try overlapping dates for the same room and verify that the booking conflict is rejected.

4. **Administrator Portal:** Sign in with an administrator account and inspect dashboard statistics, room management, booking management, payment status, content management, staff management, notifications, and account settings.

5. **Staff Portal:** Sign in with a staff account and inspect the dashboard, booking-related tasks, room status controls, guest service requests, and profile settings.

Use test data in a local development database.

---

## Security

### Implemented Security Measures

The current application includes the following security-related implementations:

- Passwords are stored and verified using PHP `password_hash()` and `password_verify()`.
- Database operations use PDO.
- User-provided values in the main booking, contact, newsletter, and portal action flows use parameterized SQL statements.
- Form submissions use CSRF tokens through shared application helpers.
- Login sessions use HTTP-only and `SameSite=Lax` cookies.
- The secure-cookie flag is enabled when requests use HTTPS.
- Admin and staff login regenerate the session ID after successful authentication.
- Important request fields are validated, including email addresses, booking dates, guest counts, and identifiers.
- Room-image uploads validate file extensions, detected MIME types, and a 5 MB file size limit.

These implementations are not a substitute for a complete security audit.

### Recommended Before Production

- Use HTTPS for all production traffic.
- Use a dedicated MySQL account with least-privilege permissions.
- Replace local XAMPP database credentials with strong production credentials.
- Disable PHP error display in production.
- Protect application logs.
- Review input validation and output escaping across all endpoints and views.
- Review file-upload handling and server permissions.
- Consider storing uploaded files outside the public web root.
- Implement login rate limiting and appropriate monitoring.
- Back up the database and uploaded content regularly.
- Test database backup restoration.
- Deploy using a properly configured production web server.

**Note:** PHP's built-in development server is intended for local development and should not be used for production hosting.

---

## Future Improvements

The following are possible future enhancements and are not currently implemented:

- Online payment gateway integration.
- Advanced booking analytics.
- Improved operational reporting.
- Automated email booking notifications.
- Additional security enhancements.
- Production monitoring and optimization.

---

## Author

**Samuditha Kavishka**

**Project:** Forest Peak Cabana


**Project Type:** Resort Booking Management System

**Technology:** PHP, MySQL, HTML, CSS, and JavaScript

---
