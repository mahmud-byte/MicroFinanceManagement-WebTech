# MicroFinance Management

## Run locally with XAMPP

1. Start Apache and MySQL in XAMPP.
2. Import `database/schema.sql` through phpMyAdmin.
3. Copy `Model/Database.local.example.php` to `Model/Database.local.php` and set your local MySQL credentials.
4. Open `http://localhost/MicroFinanceManagement/`.

The public Home page is available without signing in. Borrower login opens the protected Dashboard. Profile and loan-application routes require an authenticated Borrower session.

## Borrower database operations

The Borrower MVC flow has more than eight database operations:

1. Register a Borrower (insert).
2. Look up a username/email during login.
3. Check username availability (AJAX read).
4. Display the signed-in Borrower's own profile.
5. Update the Borrower's own profile.
6. Change the Borrower's password.
7. Delete the Borrower's own account.
8. Create a loan application.
9. List the Borrower's own applications.
10. Search the Borrower's applications.
11. Update a pending application.
12. Delete a pending application.

Borrower-owned records are always filtered by the authenticated borrower ID. Loan applications are stored in the separate `loan_applications` table.

The registration form includes server-side PHP validation, browser-side JavaScript validation, and an AJAX/JSON username-availability check. Loan search uses an authenticated AJAX/JSON endpoint. Login does not store usernames or passwords in cookies.
