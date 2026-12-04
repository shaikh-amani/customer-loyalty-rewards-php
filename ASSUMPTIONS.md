# Assumptions and Decisions

The assignment leaves several business rules open. This project uses these assumptions:

1. **Customer identity:** A customer registers with name, email and password. Email is unique. Email verification is not implemented in this classroom version.
2. **Purchase proof:** Each physical box contains a unique random alphanumeric code. A customer proves possession by entering that code after purchase.
3. **Code generation:** Only an authenticated admin can generate codes. Codes are intended to be inserted into boxes during packaging.
4. **Code security:** The database stores only a SHA-256 hash of each code, not its plain text. Plain codes are displayed once when generated so the factory can export/print them.
5. **One-time use:** Each code can be redeemed once only. A database unique constraint and transaction/row lock protect against reuse and simultaneous requests.
6. **Points:** Each code has a fixed point value assigned by the admin at generation time. Customers cannot edit this value.
7. **Rewards:** Admin creates rewards with a point cost. Customers can redeem a reward if their balance is sufficient.
8. **Reward fulfillment:** A redemption is recorded as pending. The factory/admin marks it fulfilled outside the application; this version does not manage shipping.
9. **Roles:** There are two roles: customer and admin. Admin accounts are created using the one-time setup page.
10. **Product catalog:** A full product catalogue and inventory integration are out of scope; the code itself identifies an eligible box.
11. **Fraud monitoring:** Admin can review code status, customer activity and redemption records. Basic server-side validation is included; advanced device fingerprinting and fraud scoring are not.
12. **Currency and geography:** The application is currency-neutral and assumes one factory/business.
13. **Deployment:** Local XAMPP/MySQL is the expected academic environment. Production deployment requires HTTPS, secure environment configuration, backups and additional abuse controls.
