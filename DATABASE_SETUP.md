# Database Configuration Guide

## Current Database Setup

The application is currently configured to use **SQLite** by default.

### Database Location

**SQLite Database File:**
- **Path:** `spark-app/database/database.sqlite`
- **Configuration:** `config/database.php` (line 37)

### Configuration Files

1. **`config/database.php`** - Main database configuration
   - Default connection: `env('DB_CONNECTION', 'sqlite')` (line 19)
   - SQLite path: `database_path('database.sqlite')` (line 37)

2. **`.env` file** - Environment variables (create if doesn't exist)
   - Controls which database to use
   - Contains database credentials

## Switching to MySQL/PostgreSQL

### Step 1: Update `.env` file

Create or edit `.env` file in the `spark-app` directory:

**For MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spark_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

**For PostgreSQL:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=spark_db
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

**For SQLite (Current):**
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Step 2: Create Database

**MySQL:**
```sql
CREATE DATABASE spark_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**PostgreSQL:**
```sql
CREATE DATABASE spark_db;
```

### Step 3: Run Migrations

```bash
cd spark-app
php artisan migrate
php artisan db:seed
```

## Database Connection Details

### SQLite (Current)
- **Driver:** SQLite
- **File Location:** `database/database.sqlite`
- **No server required** - file-based database
- **Good for:** Development, small projects

### MySQL
- **Driver:** MySQL
- **Host:** 127.0.0.1 (localhost)
- **Port:** 3306
- **Good for:** Production, larger applications

### PostgreSQL
- **Driver:** PostgreSQL
- **Host:** 127.0.0.1 (localhost)
- **Port:** 5432
- **Good for:** Production, complex queries

## Configuration Reference

All database connections are defined in:
- **File:** `spark-app/config/database.php`
- **Lines 32-115:** Connection configurations

The active connection is determined by:
- **`.env` file:** `DB_CONNECTION` variable
- **Default:** SQLite (if `.env` not set)

