# Solution: DROP DATABASE Statement Disabled

## Problem Description

You're encountering the error "已禁用'删除数据库'语句" (DELETE database statement has been disabled) when trying to import the [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql) file. This occurs because many MySQL installations disable the [DROP DATABASE](file:///c:/xampp2/htdocs/ECMC/database.sql#L6-L6) statement for security reasons.

## Root Cause

The [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql) file contains a [DROP DATABASE IF EXISTS ecommerce_db](file:///c:/xampp2/htdocs/ECMC/database.sql#L6-L6) statement on line 6, which some MySQL configurations prohibit for security purposes.

## Solutions

### Solution 1: Use the Modified Database Script (Recommended)

We've provided a modified database script that removes the problematic DROP statement:

1. Use the provided [database_modified.sql](file:///c:/xampp2/htdocs/ECMC/database_modified.sql) file instead of [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql)
2. Manually create the database before importing the script

### Solution 2: Manual Database Creation

1. Create the database manually through phpMyAdmin:
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
   - Click "New" or "Create database"
   - Enter `ecommerce_db` as the database name
   - Set charset to `utf8mb4` and collation to `utf8mb4_unicode_ci`
   - Click "Create"

2. Import the modified SQL script:
   - Select the `ecommerce_db` database
   - Click the "Import" tab
   - Choose [database_modified.sql](file:///c:/xampp2/htdocs/ECMC/database_modified.sql) (or [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql) with the DROP statement commented out)
   - Click "Go"

### Solution 3: Comment Out the DROP Statement

If you prefer to use the original [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql) file:

1. Open [database.sql](file:///c:/xampp2/htdocs/ECMC/database.sql) in a text editor
2. Comment out or remove line 6:
   ```sql
   -- DROP DATABASE IF EXISTS ecommerce_db;
   ```
3. Save the file and import it normally

## Updated Installation Steps

1. **Create Database**:
   - Open phpMyAdmin
   - Create database named `ecommerce_db` with charset `utf8mb4`

2. **Import Tables and Data**:
   - Select `ecommerce_db` database
   - Go to "Import" tab
   - Choose [database_modified.sql](file:///c:/xampp2/htdocs/ECMC/database_modified.sql)
   - Click "Go"

3. **Continue with Normal Installation**:
   - Configure database connection in `config/db.php`
   - Set file permissions
   - Access the website

## Verification

After successful import, you should see all tables (users, categories, products, orders, order_items) in the `ecommerce_db` database with sample data populated.

## Additional Notes

- The modified script maintains all functionality except the automatic database dropping
- This approach is actually safer for production environments
- Remember to change default passwords after installation