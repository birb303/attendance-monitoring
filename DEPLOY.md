# Deploying the RFID Attendance System (portfolio demo)

Needs a host with PHP 8 and MySQL (for example InfinityFree, free).

1. In the host's control panel, create a MySQL database. Note its host name, database name, user name and password.
2. Open phpMyAdmin for that database and import `schema.sql`, then `demo-seed.sql` (made-up demo data).
3. Upload every file in this folder to the site's `htdocs` folder (the `rfid-deploy.zip` file has them all).
4. On the host, copy `config.example.php` to `config.php` and fill in the four database values. `config.php` is never committed.
5. Open `login.php` and sign in with the demo logins:
   - Admin: `demo-admin` / `demo1234`
   - User: `demo-user` / `demo1234`

Card scanning needs the Arduino reader, so the live demo shows the dashboards, student records and exports with sample data.
