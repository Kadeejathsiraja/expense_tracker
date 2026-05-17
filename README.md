# Daily Expense Tracker

A simple PHP/MySQL personal expense tracker with user authentication, income/expense CRUD, and monthly summaries.

**Requirements**
- XAMPP (Apache + MySQL) or another PHP+MySQL stack
- PHP 8.x (project was developed with PHP 8.2)
- MySQL / MariaDB

**Quick setup**
1. Place the project folder in your webserver root (e.g., `C:/xampp/htdocs/daily_expense_tracker`).
2. Start Apache and MySQL (XAMPP Control Panel).
3. Import the database: Open phpMyAdmin and import [daily_expense_db.sql](daily_expense_db.sql#L1), or from a shell run:

```bash
mysql -u root -p < daily_expense_db.sql
```

4. Update database credentials if needed in [db_connect.php](db_connect.php#L1).
5. Open the app in your browser: `http://localhost/daily_expense_tracker/`.
6. Register a new account via the Register page or use the seeded users in the SQL dump.

**Main pages / files**
- [index.php](index.php#L1): Dashboard with totals and monthly summary
- [login.php](login.php#L1): Login page
- [register.php](register.php#L1): Registration page
- [add_expense.php](add_expense.php#L1), [view_expense.php](view_expense.php#L1), [edit_expense.php](edit_expense.php#L1), [delete_expense.php](delete_expense.php#L1)
- [add_income.php](add_income.php#L1), [view_income.php](view_income.php#L1), [edit_income.php](edit_income.php#L1), [delete_income.php](delete_income.php#L1)
- [daily_expense_db.sql](daily_expense_db.sql#L1): Database schema and seed data
- [db_connect.php](db_connect.php#L1): Database connection (configure credentials here)
- [style.css](style.css#L1): Basic styling

**Features**
- User registration and login (passwords stored hashed with `password_hash`).
- Add / view / edit / delete expenses and incomes.
- Categories table with sample categories.
- Monthly summary and overall balance on dashboard.

**Security & improvements (recommended)**
- Use prepared statements for all queries (some pages use direct interpolation of `user_id`).
- Move DB credentials to an environment or config file outside webroot.
- Add CSRF protection and server-side input validation.
- Use HTTPS in production and set secure cookie flags for sessions.
- Sanitize/escape outputs (HTML escaping is used in some places but review all templates).

**Troubleshooting**
- "Cannot connect to database": check `db_connect.php` credentials and that MySQL is running.
- SQL import errors: ensure the database `daily_expense_db` exists or import using phpMyAdmin which will create it.

If you want, I can harden the app (parameterize remaining queries, add CSRF tokens, or add a small setup script). Which should I do next?

**Before pushing to Git**
- **Remove local credentials:** Replace `db_connect.php` with `db_connect.example.php` and configure real credentials via environment variables. A sample `db_connect.example.php` is included.
- **Ignore sensitive files:** `.gitignore` now contains `db_connect.php` to prevent accidental commits. If you already committed it, run:

```bash
git rm --cached db_connect.php
git commit -m "Remove local DB credentials from repo"
```

- **Push commands:**

```bash
git init
git add .
git commit -m "Initial commit"
# create a GitHub repo via the website or use the GitHub CLI, then:
git remote add origin <your-repo-url>
git branch -M main
git push -u origin main
```

If you'd like, I can create the `.gitignore` and example connect file for you (done), or prepare a `.env`-based setup — tell me which.