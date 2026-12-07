# Online Cooking Class Booking System

A PHP/MySQL MVC application for a cooking school. Admins manage chefs, classes and bookings. Students register, log in, browse classes and submit bookings.

## Requirements
- XAMPP (Apache, PHP 8.0+ and MySQL/MariaDB)
- A modern browser

No Bootstrap, Laravel, React or other frontend/backend framework is used. The interface uses HTML5, CSS3 and vanilla JavaScript.

## Installation on XAMPP
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`.
3. Import `database/schema.sql` (it creates the `cooking_class_booking` database and its four tables).
4. Optional: import `database/seed.sql` to add sample chefs and future classes.
5. If your MySQL root account has a password, update the credentials in `src/Config/Database.php`.
6. Open `http://localhost/cooking-class-booking/public/index.php?r=admin.setup`.
7. Create the first administrator. This setup page automatically closes once an admin account exists.
8. Log in as admin. Add/edit chefs and classes, then review student bookings.
9. Students use `http://localhost/cooking-class-booking/public/index.php?r=register` to register, then log in.

## Main routes
- `index.php?r=admin.setup` — one-time admin setup
- `index.php?r=register` — student registration
- `index.php?r=login` — login
- `index.php?r=student.dashboard` — student home (login required)
- `index.php?r=classes` — upcoming classes
- `index.php?r=chefs` — chef directory
- `index.php?r=student.bookings` — student's bookings
- `index.php?r=admin.dashboard` — admin dashboard
- `index.php?r=admin.chefs` — chef management
- `index.php?r=admin.classes` — class management
- `index.php?r=admin.bookings` — booking management
- `index.php?r=api.classes` — JSON endpoint (login required)

## Database design
The database follows the assignment's four entities: `users`, `chefs`, `classes`, and `bookings`. Primary keys and foreign keys are defined in `schema.sql`. The `users.role` field distinguishes admin and student accounts. Passwords are stored as hashes, never as plain text.

## Booking and payment note
A student booking is recorded as `pending`. The class price is displayed, and the administrator confirms or cancels the booking after arranging payment. No payment gateway or payment credentials were supplied in the assignment, so this project does not pretend to process online card/mobile-money payments. A real payment integration would require an approved provider and additional payment records.

## Security and validation
- PDO prepared statements for database access
- `password_hash()` / `password_verify()`
- Session regeneration after login
- Role checks for admin/student pages
- CSRF token checks on forms that change data
- Server-side input validation
- HTML output escaped with `htmlspecialchars()` via `e()`
- Booking capacity and duplicate-booking checks inside a database transaction

## Testing
See `docs/TEST_PLAN.md` for manual test cases, including successful and failure paths.
