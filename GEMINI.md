# Project Improvement Plan - Freshshop

This document outlines the recommended improvements for the Freshshop project, focusing on architectural consistency, security, and data integrity.

## 1. Database Architecture & Consistency

### Current Issues:
- **Inconsistent Schema:** The project uses both `product` (singular) and `products` (plural) tables across different scripts (`DATABASE.sql` vs `products.sql`).
- **Mixed Connection Methods:** Some files use PDO (`index.php`, `login_pc.php`), while others use mysqli (`php/get-products.php`).
- **Missing Connection Logic:** `config.php` defines connection variables but does not instantiate the `$conn` object, leading to "Undefined variable" errors.

### Proposed Actions:
- **Unify Schema:** Standardize on one set of table names. Recommend using `products` (plural) and `customers` (plural) as per common conventions.
- **Single Connection Method:** Standardize all database interactions to use **PDO**.
- **Centralize Connection:** Update `config.php` to create a shared PDO instance.

## 2. Security Enhancements

### Current Issues:
- **Plaintext Passwords:** Passwords in the `custommer` table are stored as plain text (`varchar(15)`).
- **SQL Injection Risk:** While `login_pc.php` uses prepared statements, other files (like `php/get-products.php`) might be vulnerable.

### Proposed Actions:
- **Password Hashing:** Implement `password_hash()` during registration and `password_verify()` during login.
- **Increase Column Length:** Update password columns to `VARCHAR(255)` to accommodate hashes.
- **Enforce Prepared Statements:** Ensure all dynamic queries use PDO prepared statements.

## 3. Data Integrity & "Continuous Updating"

### Objective:
Implement "continuous data updating" as requested for `login_pc.php` and other critical tables.

### Proposed Actions:
- **Audit Columns:** Add `created_at` and `updated_at` columns to all tables.
  ```sql
  ALTER TABLE custommer ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
  ```
- **Login Tracking:** Update `login_pc.php` (line 11 and following) to record the last login time.
  - **Instruction:** After successful authentication (line 11), execute an `UPDATE` query to refresh the `updated_at` column for the logged-in user. This ensures "continuous data updating" of user activity.

## 4. Code Refactoring

- **Error Handling:** Implement `try-catch` blocks around database operations.
- **Session Management:** Centralize `session_start()` and authentication checks (improve `check_login.php`).
- **Clean URLs:** Consider using `.htaccess` for prettier URLs (e.g., `/shop` instead of `/shop.php`).

## 5. Implementation Roadmap

1. **Step 1:** Fix `config.php` to establish a PDO connection.
2. **Step 2:** Refactor `login_pc.php` and `index.php` to use the shared connection and add login tracking.
3. **Step 3:** Migrate `mysqli` scripts to `PDO`.
4. **Step 4:** Implement password hashing.
5. **Step 5:** Add timestamps to all database tables.
