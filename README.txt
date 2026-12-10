# CS305-Task12
Task 12 - Skeleton Project

Deven Miller - 903048525
CS305 - Software Engineering

**Test Credentials**
Username: student | Password: Pass1234!

**Setup & Run**

Option A: Local with XAMPP
1. Install & Start Services: Open XAMPP Control Panel and start both Apache and MySQL modules.
2. Place Files: Copy this repository folder ('CS305-Task12') into XAMPP web root directory.
3. Create Database & Test User
    3a. Open `http://localhost/phpmyadmin` in your browser
    3b. Click the **SQL** tab (or **Import** tab) and run the included `database.sql` script. This creates the `user_auth` database, the `users` table (`id`, `username`, `password_hash`), and inserts the pre-hashed `student` test account.
4. Verify Database Credentials: Open `db.php` and ensure `$host` is set to `"127.0.0.1"` (or `"localhost"`), `$db_user` is `"root"`, and `$db_pass` is `""` (default XAMPP settings).
5. Launch: Open your browser and navigate to:
   `http://localhost/CS305-Task12/login.php`

Option B: Running in GitHub Codespace
1. Open this repository in a **GitHub Codespace**.
2. Start the MariaDB database service and import the schema:
   ```bash
   sudo service mariadb start
   mysql -u root < database.sql

1. Start PHP web server.
php -S 0.0.0.0:8000
2. Open the forwarded port 8000 URL in your browser and append /login.php to the end of the address.

**File Overview**
- login.php: Self-submitting login form validating credentials via MySQLi queries and password_verify(). Initializes $_SESSION['username']. Redirects authenticated users to dashboard.php.
- dashboard.php: Redirects unauthenticated visitors back to login.php and displays a personalized welcome message
- logout.php: Destroys active session and redirects to login.php
- db.php: Reusable database connection config
- database.sql: SQL setup script for 'user_auth' database, 'users' table, and hashed test user.
- style.css: CLean UI styling for login and dashboard cards

**Reflection**
Building this project reinforced how client to server authentication works end to end across HTML, servier-side PHP, and a relational SQL database. One of the key things I took from the project was implementing security best practices, specifically using password_hash() and password_verify() so that plain-text passwords never got stored, using prepared MySQLi statements to prevent injections, and enforcing session checks at the top of dashboard.php to prevent unauth users from bypassing the login screen via URL access. Configuring the PHP mysqli extension and MariaDB service inside a cloud container also gave me practical troubleshooting knowledge within server environments. Overall it was a very good assignment to help me practice and learn more about PHP, SQL, and Full-Stack development as a whole.