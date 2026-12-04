# Customer Loyalty Rewards System (PHP + MySQL)

A web application for a factory that sells boxed products. Each box contains a unique one-time code. Customers create an account, enter the code, and earn points. The factory owner uses an admin dashboard to monitor customers, codes, redemptions and rewards.

## Tech stack
- PHP 8.1+
- MySQL 8+
- PDO prepared statements
- HTML, CSS, Bootstrap 5 CDN
- PHP sessions and password hashing

## Main features
- Customer registration and login
- Unique product-code validation and one-time redemption
- Points ledger and customer reward balance
- Admin dashboard with totals and recent activity
- Admin can generate batches of unique product codes
- Admin can create rewards and review/redeem customer reward requests
- CSRF protection, password hashing, prepared SQL statements and session regeneration

## Setup (XAMPP)
1. Install/start Apache and MySQL in XAMPP.
2. Copy this folder into `C:\\xampp\\htdocs\\customer-loyalty-rewards-php`.
3. Open phpMyAdmin and create a database named `loyalty_rewards`.
4. Import `database/schema.sql`.
5. Copy `.env.example` to `.env` and update the database values. (This project includes a small `.env` reader; do not upload real secrets.)
6. Visit `http://localhost/customer-loyalty-rewards-php/setup_admin.php` once to create the initial admin account. Delete or rename `setup_admin.php` immediately after setup.
7. Visit `http://localhost/customer-loyalty-rewards-php/`.

Default setup admin credentials are created by the setup page; choose your own email and password.

## Generate product codes
Sign in as admin, open **Generate Codes**, and generate a batch. In a real factory workflow, print each unique code inside or under a scratch-off label on one box. Keep the generated codes secure until packaging.

## Customer flow
1. Register and sign in.
2. Enter the code printed inside a purchased box.
3. The server checks the code, marks it redeemed in a database transaction, and awards its points.
4. The customer views their balance and redeems an available reward.

## Security notes
- Codes are random, unique, and stored as SHA-256 hashes. The original code is shown only at generation time.
- A unique database constraint prevents duplicate codes.
- A transaction and row lock ensure that concurrent requests cannot redeem one code twice.
- The app never trusts points submitted by the browser.
- For production: use HTTPS, secure cookie settings, email verification, CAPTCHA/rate limiting at the web server, backups, and remove setup_admin.php.

## Repository deliverables
See `ASSUMPTIONS.md`, `AI_LOG.md`, `ARCHITECTURE.md`, and `tests/MANUAL_TEST_PLAN.md`.

## Important
This is an academic starter project. Test it locally and understand the code before your live demo. Update the AI log to accurately reflect your own prompts, observations and corrections.
