# User Management System - Usage Guide

## Prerequisites
- XAMPP/WAMP with Apache and MySQL running
- PHP 8+

## Setup
1. Open phpMyAdmin and import `database/database_schema.sql` into MySQL (this creates the database and default admin user).
2. Open the app at `http://localhost/"NAME OF FOLDER"/`.

## Default Admin Account
- Username: `admin`
- Password: `password`

## Seed Demo Users (optional)
- Visit `http://localhost/YES/seed_users.php` once.
- This inserts ~15 demo users (password for all seeded users: `password123`).

## What’s Included
- Registration page: `templates/register.php`
- Login page: `templates/login.php`
- Dashboard (requires login): `templates/dashboard.php`
- Admin users page (requires admin): `templates/all_users.php`

## How to Use
1. Register a new user at the registration page, or log in with the default admin.
2. After login, the dashboard will greet the current user.
3. If logged in as admin, open the Users page to:
   - Search users using the search box
   - Add a user using the modal (requires username, first name, last name, password ≥ 8, confirm password, optional admin toggle)

## API Endpoints (for reference)
All requests go to `includes/api.php` with an `action` parameter.
- `POST ?action=login` → `{ username, password }`
- `POST ?action=register` → `{ username, firstname, lastname, password, confirm_password }`
- `POST ?action=check_username` → `{ username }`
- `GET  ?action=get_users` (admin)
- `POST ?action=search_users` (admin) → `{ search }`
- `POST ?action=add_user` (admin) → `{ username, firstname, lastname, password, confirm_password, is_admin }`

## Notes
- Passwords are hashed using `password_hash` and verified with `password_verify`.
- Pages that require authentication or admin access will redirect if the user is not allowed.
