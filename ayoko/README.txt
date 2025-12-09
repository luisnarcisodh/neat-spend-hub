Neat Spend Hub - PHP + SQLite + Bootstrap starter project
--------------------------------------------------------

How to use:
1. Place this folder in your PHP-capable environment.
2. Run the built-in PHP dev server from the project root:
   php -S localhost:8000
3. Open in browser: http://localhost:8000/init_db.php
   This will create db/database.sqlite and seed a demo user:
   demo@demo.com / demo123
4. After init, go to http://localhost:8000/ and login.
5. Delete init_db.php or protect it after first run.

Files:
- init_db.php        : create tables + seed demo data
- db/database.sqlite : created after running init_db.php
- includes/          : config, header, navbar, footer
- auth/              : login/register/logout
- categories/        : categories CRUD
- expenses/          : expenses CRUD
- dashboard.php      : summary
- index.php          : redirect to login/dashboard

Security notes:
- Passwords are hashed with password_hash().
- All DB queries use prepared statements.
- Basic server-side validation implemented.

Good luck and let me know if you want Chart.js or export features added.
