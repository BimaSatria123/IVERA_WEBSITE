# IVERA Authentication (PHP + MySQL)

## Included
- `register.php`: creates an account and assigns the default `user` role.
- `login.php`: verifies credentials and starts a PHP session. Successful login redirects to `Frontend/User/user.html`.
- `logout.php`: clears the session.
- `config/database.php`: PDO database connection.
- `database/ivera.sql`: extensible database schema (`users`, `roles`, `user_roles`).

## Setup with XAMPP
1. Copy the `IVERA_WEBSITE` folder into `C:/xampp/htdocs/` (or your Apache document root).
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Choose **Import**, select `Backend/database/ivera.sql`, then click **Import**. The script creates `ivera_db`.
5. Check `Backend/config/database.php`. Default XAMPP credentials are host `127.0.0.1`, user `root`, and an empty password. Change them if yours differ.
6. Open `http://localhost/IVERA_WEBSITE/Frontend/SignUp.html`, create an account, then log in at `login.html`.

## Password security
Passwords are stored using PHP `password_hash()` and checked with `password_verify()`. MD5 is intentionally not used: it is fast and unsuitable for password storage. PHP's password API uses a salted adaptive algorithm and supports automatic rehashing.

## Extending the database
The schema keeps identity and authorization separate. Add new feature tables (for example `bookings`, `notifications`, `activity_logs`, or `room_requests`) without changing the login tables. Reference `users.id` with a foreign key when a feature belongs to a user. Roles can be expanded by inserting rows into `roles` and assigning them through `user_roles`.

## Important note about the current destination page
The successful login flow redirects to the existing `Frontend/User/user.html` exactly as requested. That HTML page has not been redesigned or modified. Because it remains a static HTML file, it does not itself enforce a server-side session check; protect it later by converting it to PHP and checking `$_SESSION['user']` before output.
