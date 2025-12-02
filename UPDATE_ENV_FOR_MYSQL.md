# Update .env File for MySQL Connection

## IMPORTANT: Update Your .env File

Your `.env` file in the `spark-app` directory needs to have these MySQL settings:

### Required Settings (around lines 23-29):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spark_app
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

### Complete Steps:

1. **Open** `spark-app/.env` file

2. **Find** the database section (around lines 23-29)

3. **Change** from:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=database/database.sqlite
   ```

4. **To**:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spark_app
   DB_USERNAME=root
   DB_PASSWORD=your_actual_mysql_password
   ```

5. **Save** the file

6. **Run** these commands:
   ```bash
   cd spark-app
   php artisan config:clear
   php artisan cache:clear
   ```

7. **Verify** connection:
   ```bash
   php verify-mysql-connection.php
   ```

## Database Status

✅ The `spark_app` database has been created in MySQL
✅ All 13 tables have been created:
   - users (with 2 seeded users)
   - movies
   - showtimes
   - seats
   - bookings
   - cache, sessions, jobs, etc.

## Check phpMyAdmin

After updating `.env` and clearing cache, you should see all tables at:
http://localhost/phpmyadmin/index.php?route=/database/structure&db=spark_app

