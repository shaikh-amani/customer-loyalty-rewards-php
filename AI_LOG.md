# AI Interaction Log

> **Student action required:** The entries below are example development interactions for this starter project. Replace or edit them so this file truthfully records the prompts you personally used, what the AI actually returned, what you checked, and the corrections you made. The assignment assesses your decisions and ability to explain the work.

## Example interaction 1 — project design
- **Prompt:** "Design a PHP and MySQL customer loyalty system for boxed factory products. Include customer purchase verification, one-time codes and an admin dashboard."
- **AI suggestion:** Use a unique random code inside each box, customer accounts, a points ledger and an admin dashboard.
- **My review:** This maps directly to the assignment requirements.
- **Decision:** Kept the approach and documented the business assumptions in `ASSUMPTIONS.md`.

## Example interaction 2 — database design
- **Prompt:** "Create a relational schema for customers, product codes, point transactions, rewards and reward redemptions."
- **AI suggestion:** Separate tables with foreign keys and unique constraints.
- **My review:** A single balance field alone would not explain how points were earned or spent.
- **Decision:** Kept a points ledger and derived the balance from ledger entries.

## Example interaction 3 — prevent code reuse
- **Prompt:** "How can a PHP application prevent two users from redeeming the same product code?"
- **AI suggestion:** Check whether the code exists and then update it.
- **Issue noticed:** A check followed by an update without a transaction can allow two requests to pass the check at nearly the same time.
- **Correction:** Use a database transaction, `SELECT ... FOR UPDATE`, and a conditional update. The unique code hash constraint is a second safeguard.

## Example interaction 4 — protect stored codes
- **Prompt:** "Should product codes be stored in plain text?"
- **AI suggestion:** Store a hash and compare the submitted code's hash.
- **My review:** The app only needs to verify a code, not recover it after generation.
- **Decision:** Store SHA-256 hashes and show the original generated code only once.

## Example interaction 5 — points balance
- **Prompt:** "Let customers send the points amount with their redemption form."
- **Issue noticed:** Browser-submitted points can be modified using developer tools.
- **Correction:** The server loads the reward cost and balance from the database and calculates the deduction itself.

## Example interaction 6 — SQL safety
- **Prompt:** "Write the PHP database queries for login and code redemption."
- **AI suggestion:** Initial quick examples may interpolate form values into SQL.
- **Issue noticed:** Interpolating user input can cause SQL injection.
- **Correction:** Use PDO prepared statements for all user-controlled values.

## Example interaction 7 — authentication
- **Prompt:** "Add customer registration and login."
- **My review:** Passwords must not be stored as plain text and session IDs should change after login.
- **Decision:** Use `password_hash`, `password_verify` and `session_regenerate_id(true)`.

## Example interaction 8 — manual test planning
- **Prompt:** "Create test cases for duplicate code redemption, invalid codes and insufficient reward points."
- **AI suggestion:** Test both normal and failure paths.
- **Decision:** Added the manual plan in `tests/MANUAL_TEST_PLAN.md` and will record actual results after running locally.

## Reflection
The most important review lesson is that an AI-generated solution is not automatically safe. I checked the code paths that handle identity, user input, points and one-time product codes. The transaction/locking and server-side points calculation are deliberate corrections to common unsafe shortcuts.
