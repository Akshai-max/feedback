# Feedback Application

Plain PHP + PostgreSQL (Aiven) feedback portal with user/admin roles, session auth, and feedback submission.

## Quick start
1) Set environment variables (or `.env`) for DB/paths:
```
PGHOST=your-postgres-host
PGPORT=your-postgres-port
PGDATABASE=your-database
PGUSER=your-username
PGPASSWORD=your-password
PGSSLROOTCERT=/absolute/path/to/ca.pem
BASE_PATH=/feedback   # or "/" if deployed at root
```
2) Ensure `pdo_pgsql` is enabled in PHP.
3) Run schema:
```
psql "host=$PGHOST port=$PGPORT dbname=$PGDATABASE user=$PGUSER password=$PGPASSWORD sslmode=require sslrootcert=$PGSSLROOTCERT" -f sql/schema.sql
```

## Admin credentials (default)
- Email: `admin@feedback.quiz.com`
- Password: `Admin@Quiz`

> Update these in the database after first login for security.

## Project structure
- `config/db.php` — PDO connection + helpers
- `auth/` — login/register/logout
- `middleware/` — auth/admin checks
- `user/dashboard.php` — submit feedback
- `admin/dashboard.php` — view feedback
- `assets/` — CSS/JS
- `sql/schema.sql` — tables + seed

## Notes
- Uses `sslmode=require` for Aiven PostgreSQL.
- Output escaping (`e()`) and prepared statements throughout.
- Flash messages via session.***

