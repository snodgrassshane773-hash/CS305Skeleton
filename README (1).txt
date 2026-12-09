Secure Login System with a Functional Dashboard (XAMPP)
CS 305 / CIT 332 - Software Engineering - Task 12

Name: Shane Snodgrass
Student ID: 903034061

TEST CREDENTIALS
  Username: student
  Password: student123

SETUP
1. Install XAMPP and start Apache and MySQL in the XAMPP Control Panel.
2. Copy this folder to C:\xampp\htdocs\CS305Skeleton
   (or /opt/lampp/htdocs/login_project on Linux/Mac).
3. Open http://localhost/phpmyadmin, click the "SQL" tab, paste the contents of
   database.sql, and click Go. This creates the user_auth database, the users
   table, and the test user.
4. Visit http://localhost/CS305Skeleton/login.php and log in with the test credentials.

If your MySQL root user has a password, change $db_pass at the top of login.php.

FILES
  login.php      Login form + authentication (prepared statement + password_verify)
  dashboard.php  Protected page; redirects to login if there is no session
  logout.php     Destroys the session and returns to login
  style.css      Styling (bonus)
  database.sql   Creates the database, table, and test user
  hash.php       Optional helper to generate a hash for a different password (delete after use)

REFLECTION
In this project I learned how a PHP login system fits together: an HTML form posts to a PHP script, the script checks the credentials in a MySQL database, and a session keeps the user logged in across pages. Using password_hash() and password_verify() taught me that passwords should never be stored as plain text, because the database only holds a hash that can't be reversed. I also used MySQLi prepared statements so user input never goes directly into the SQL query, and I used htmlspecialchars() when displaying the username on the dashboard. The dashboard checks the session on every load, which showed me that protecting a page has to happen on the server and not just by hiding a link.

The most challenging part was the setup. MySQL wouldn't start in XAMPP because another MySQL service was already using port 3306, and I had to find and stop it. My SQL script also partly failed in phpMyAdmin because pasting it collapsed the line breaks, which turned part of the script into a comment, so I had to rewrite it without comments. These problems showed me that a lot of web development is troubleshooting the environment as much as writing code, and that reading the error message and logs is the fastest way to find the cause.
