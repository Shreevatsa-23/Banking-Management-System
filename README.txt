SECUREBANK - BANK MANAGEMENT SYSTEM (PHP + MySQL + XAMPP)
========================================================

FEATURES
- Customer registration and login
- Automatic unique account number generation
- Customer dashboard and balance
- Transfer money between registered accounts
- Transaction history for both sender and receiver
- Loan application and status tracking
- Admin login, customer list, transaction list
- Admin approval/rejection of loan applications
- Approved loan amount is credited once; processed loans cannot be approved again

REQUIREMENTS
- XAMPP with Apache and MySQL
- Web browser

INSTALLATION
1. Extract the ZIP file.
2. Copy the folder "banking_management_system" into:
   C:\xampp\htdocs\
3. Open XAMPP Control Panel.
4. Start Apache and MySQL.
5. Open http://localhost/phpmyadmin
6. Select Import, choose database.sql from this project folder, and click Import/Go.
   The SQL creates the bankdb database and required tables.
7. Check config.php. Default XAMPP settings are:
   DB_HOST = localhost
   DB_USER = root
   DB_PASS = (empty)
   DB_NAME = bankdb
   If your MySQL root account has a password, update DB_PASS.
8. Open this URL once:
   http://localhost/banking_management_system/setup_admin.php
9. Admin login:
   Username: admin
   Password: admin123
10. Delete setup_admin.php after the admin account is created.
11. Open:
   http://localhost/banking_management_system/

HOW TO TEST
1. Register two different customer accounts using two different email addresses.
2. Log in as the first customer and copy the second customer's account number.
3. Open Transfer, enter the second account number and amount, then submit.
4. Check Transactions from both customer accounts: sender sees a debit and receiver sees a credit.
5. Apply for a loan from the customer account.
6. Log out, sign in as admin, and approve/reject the loan.
7. Log back into the customer account and check the updated balance and loan status.

IMPORTANT NOTES
- This is an academic/demo project, not production banking software.
- The default new-account opening balance is ₹1,000.00. Change $balance in register.php if needed.
- Passwords are stored using PHP password_hash().
- Use only test data. Do not use real banking credentials or money.
- Keep setup_admin.php deleted after initial setup.
