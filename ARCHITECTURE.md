# Architecture

## Stack choice
PHP 8.1 and MySQL were selected because they are widely available in XAMPP and are suitable for a small server-rendered academic web application. PDO provides prepared statements and transaction support without requiring a large framework.

## Components
- **Browser UI:** Registration, login, code submission, customer dashboard, rewards and admin pages.
- **PHP application:** Session authentication, role checks, validation, code hashing, points calculations and admin actions.
- **MySQL:** Stores accounts, product-code hashes, point ledger entries, reward definitions and redemptions.

## Data model
- `users`: customer/admin account and role.
- `product_codes`: unique hashed code, points, status, redeemer and timestamp.
- `point_transactions`: append-only record of earned and spent points.
- `rewards`: reward name, description, point cost and active state.
- `redemptions`: customer reward request and fulfillment status.

## Diagram

```text
+------------------+       HTTPS/HTTP        +----------------------+
| Customer / Admin | <---------------------> | PHP pages + sessions |
+------------------+                         +----------+-----------+
                                                       |
                                                       | PDO prepared SQL
                                                       v
                                            +------------------------+
                                            |       MySQL DB         |
                                            | users                  |
                                            | product_codes          |
                                            | point_transactions     |
                                            | rewards                |
                                            | redemptions            |
                                            +------------------------+

Customer: register/login -> enter box code -> validate + lock -> points ledger
Admin: dashboard -> generate codes -> monitor users/codes/redemptions -> fulfill
```

## Code redemption sequence
1. Require a logged-in customer and validate the CSRF token.
2. Normalize and hash the entered code.
3. Start a transaction and select the matching code row using `FOR UPDATE`.
4. Reject if the code does not exist or is already redeemed.
5. Mark it redeemed for the current user and insert an `earn` ledger row.
6. Commit. Any failure rolls back.

## Points calculation
The balance is `SUM(points)` for the customer. Earn entries are positive; reward redemption entries are negative. The browser never supplies the authoritative balance or reward cost.

## Security controls
- `password_hash` / `password_verify`
- PDO prepared statements
- CSRF tokens on state-changing forms
- Role-based admin checks
- Session ID regeneration after login
- SHA-256 code hashes and unique index
- Transactional row locking for one-time redemption
