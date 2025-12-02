# MySQL Database Setup Guide

## Step 1: Verify Your .env File

Make sure your `.env` file (in `spark-app` directory) has these MySQL settings at lines 23-29:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

## Step 2: Clear Configuration Cache

Run these commands to ensure Laravel reads your .env file:

```bash
cd spark-app
php artisan config:clear
php artisan cache:clear
```

## Step 3: Create MySQL Database

Create the database in MySQL:

```sql
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use MySQL command line:
```bash
mysql -u root -p
CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

## Step 4: Run Migrations

This will create all the tables in your MySQL database:

```bash
cd spark-app
php artisan migrate
```

## Step 5: Seed Initial Data

This will create admin and user accounts:

```bash
php artisan db:seed
```

## Step 6: Verify Connection

Run the setup script to verify:

```bash
php setup-mysql.php
```

## All Tables Created

The migrations will create these tables:
- `users` - User accounts with roles
- `movies` - Movie information
- `showtimes` - Movie show schedules
- `seats` - Seat availability
- `bookings` - Ticket bookings
- `cache` - Cache storage
- `sessions` - Session storage
- `jobs` - Queue jobs
- `password_reset_tokens` - Password resets
- `migrations` - Migration tracking

## Troubleshooting

If you get connection errors:
1. Verify MySQL is running
2. Check username/password in .env
3. Ensure database exists
4. Check MySQL user has proper permissions
5. Clear config cache: `php artisan config:clear`

