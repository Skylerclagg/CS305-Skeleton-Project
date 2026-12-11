CS 305 - Task 12: Skeleton Project
Secure Login System with a Functional Dashboard (XAMPP)
=======================================================

Name:       Skyler Clagg
Student ID: 901-88-4391


TEST CREDENTIALS
----------------
Username: student
Password: CS305pass!


PROJECT FILES
-------------
login.php      Login form; checks credentials with password_verify() and starts the session
dashboard.php  Protected page; redirects to login.php if no session; shows "Welcome, [username]!"
logout.php     Destroys the session and redirects to login.php
config.php     Database connection settings (XAMPP defaults: root / no password)
database.sql   Creates the user_auth database, users table, and the test user
style.css      Styling for the login and dashboard pages (bonus)
demo.mov       Demo video: login error, successful login, dashboard, logout, session protection


SETUP AND RUN
-------------
1. Install XAMPP and open the XAMPP Control Panel.
2. Start the Apache and MySQL modules.
3. Copy this whole folder into XAMPP's htdocs folder, named login_project:
     Windows:    C:\xampp\htdocs\login_project
     Linux/Mac:  /opt/lampp/htdocs/login_project
4. Create the database:
     a. Go to http://localhost/phpmyadmin
     b. Click the "Import" tab, choose database.sql, and click "Import"
        (or open the "SQL" tab, paste the contents of database.sql, and click "Go").
     This creates the user_auth database, the users table
     (id INT PK AUTO_INCREMENT, username VARCHAR(50) UNIQUE, password_hash VARCHAR(255)),
     and the test user above.
5. Open http://localhost/login_project/login.php
6. Log in with the test credentials. You will be redirected to the dashboard.
   Click "Logout" to end the session and return to the login page.

If your MySQL root account has a password, edit DB_PASS in config.php.

Adding another user (optional):
  Make a temporary file htdocs/hash.php containing
      <?php echo password_hash("your_password", PASSWORD_DEFAULT); ?>
  visit http://localhost/hash.php, copy the hash, delete hash.php, then run:
      INSERT INTO users (username, password_hash) VALUES ('newuser', 'PASTE_HASH_HERE');


SECURITY FEATURES
-----------------
- Passwords are stored only as hashes (password_hash) and checked with password_verify().
- MySQLi prepared statements prevent SQL injection.
- The same error message is shown for an unknown username or a wrong password.
- session_regenerate_id() runs on login to prevent session fixation.
- Output is escaped with htmlspecialchars() to prevent XSS.
- The dashboard redirects to login.php when there is no session.
- Logout clears the session data, deletes the session cookie, and calls session_destroy().


REFLECTION
----------
I've mostly used Flask and React Native before, so building a login system in
plain PHP showed me how much those frameworks handle for you. I had to do every
step myself: check the password hash, start the session, protect the dashboard
and log the user out. The hardest part was remembering that session_start() has
to run at the top of every page.
