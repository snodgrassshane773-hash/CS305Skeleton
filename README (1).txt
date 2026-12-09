Secure Login System with a Functional Dashboard (XAMPP)
CS 305 / CIT 332 - Software Engineering - Task 12

Name: YOUR NAME HERE
Student ID: YOUR STUDENT ID HERE

TEST CREDENTIALS
  Username: student
  Password: student123

SETUP
1. Install XAMPP and start Apache and MySQL in the XAMPP Control Panel.
2. Copy this folder to C:\xampp\htdocs\login_project
   (or /opt/lampp/htdocs/login_project on Linux/Mac).
3. Open http://localhost/phpmyadmin, click the "SQL" tab, paste the contents of
   database.sql, and click Go. This creates the user_auth database, the users
   table, and the test user.
4. Visit http://localhost/login_project/login.php and log in with the test credentials.

If your MySQL root user has a password, change $db_pass at the top of login.php.

FILES
  login.php      Login form + authentication (prepared statement + password_verify)
  dashboard.php  Protected page; redirects to login if there is no session
  logout.php     Destroys the session and returns to login
  style.css      Styling (bonus)
  database.sql   Creates the database, table, and test user
  hash.php       Optional helper to generate a hash for a different password (delete after use)

REFLECTION
(Write 3-5 sentences in your own words: what you learned about sessions,
password hashing and prepared statements, and what was challenging.)
