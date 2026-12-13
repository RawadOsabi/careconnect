# CareConnect: clinic booking system

A full-stack web app where patients book visits with specialists and clinic staff manage every appointment from one dashboard. Built with PHP and MySQL, without CSS or JavaScript frameworks.

Team project (2 members) for CS2111 Web Development at Effat University, 2025.

**[Try the live demo](https://rawadosabi.github.io/careconnect/)** (staff login: `admin` / `CareConnect@Demo1`). GitHub Pages can't run PHP, so the demo is a browser version of the same pages and sample data: bookings and changes are saved only in your own browser. The PHP and MySQL code in this repo is the real project.

![CareConnect home page](docs/screenshots/clinic-home.jpg)

## Features

- **Book a visit:** patients choose a service and a specialist, then pick a date and time. The form is checked in the browser before it is sent.
- **Services and specialists** are loaded from the database.
- **Staff dashboard:** filter appointments by staff member and status, update a status, or delete a booking.
- **Secure staff login:** passwords are hashed, sessions protect staff pages, and the dashboard is admin-only.
- **Safe database access:** every query uses prepared statements to block SQL injection.
- **Responsive design:** 7 pages that work on desktop, tablet and phone.

## Screenshots

| Services | Booking form |
|---|---|
| ![Services](docs/screenshots/clinic-services.jpg) | ![Booking form](docs/screenshots/clinic-book.jpg) |

| Admin dashboard | Staff login |
|---|---|
| ![Dashboard](docs/screenshots/clinic-dashboard.jpg) | ![Login](docs/screenshots/clinic-login.jpg) |

## Tech stack

PHP, MySQL, JavaScript, HTML, CSS

The database has four related tables: `users`, `services`, `staff` and `appointments`, with full create, read, update and delete.

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/) (Apache, PHP and MySQL) and start Apache and MySQL.
2. Copy this folder into `xampp/htdocs/careconnect`.
3. Open phpMyAdmin, create a database named `careconnect_db`, and import `data/database.sql`.
   `data/random_appointments.sql` adds extra sample bookings if you want more data.
4. Check the database settings in `config.php` (the defaults match a fresh XAMPP install).
5. Visit `http://localhost/careconnect/`. To check your setup, open `test.php`.

### Demo login

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `CareConnect@Demo1` |
| Staff | `leo` | `CareConnect@Demo1` |

All patient records in the sample data are made up.

## Project structure

```
assets/      CSS, JavaScript and images
includes/    shared header, footer, database connection, login checks and helpers
data/        SQL files that create and fill the database
*.php        the pages: home, services, book, login, dashboard, logout
```

---

More of my work: [rawadosabi.github.io](https://rawadosabi.github.io)
