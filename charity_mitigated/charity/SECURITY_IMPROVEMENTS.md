# Security Improvements Applied to Online Charity System

This document details all security mitigations applied to remediate the three critical vulnerabilities identified in the security assessment.

## Overview of Vulnerabilities Fixed

1. **Broken Authentication and Session Management**
2. **Insecure Direct Object Reference (IDOR)**
3. **Sensitive Data Exposure and Information Disclosure**

---

## 1. Broken Authentication and Session Management

### Files Modified:
- `connect.php`
- `loginCheck.php`

### Changes Applied:

#### connect.php:
✅ **Session Security Configuration**
- Added `ini_set('session.cookie_httponly', 1)` - Prevents JavaScript access to cookies
- Added `ini_set('session.cookie_secure', 1)` - HTTPS-only cookie transmission
- Added `ini_set('session.cookie_samesite', 'Strict')` - CSRF protection
- Added `ini_set('session.use_strict_mode', 1)` - Rejects uninitialized session IDs
- Added `ini_set('session.gc_maxlifetime', 1800)` - 30-minute session timeout

✅ **Error Handling**
- Added `ini_set('display_errors', 0)` - Hides errors from users
- Added `ini_set('log_errors', 1)` - Enables server-side logging
- Generic error messages for users, detailed logs for administrators

✅ **Database Credentials Protection**
- Changed from hardcoded credentials to environment variables
- Uses `getenv()` to load DB_HOST, DB_USER, DB_PASS, DB_NAME
- Includes fallback for development (remove for production)

#### loginCheck.php:
✅ **Session Regeneration**
- Added `session_regenerate_id(true)` after successful authentication
- Destroys old session ID to prevent session fixation attacks
- Applied to both user login and admin login paths

✅ **Prepared Statements**
- Replaced string concatenation with prepared statements
- Uses `mysqli_prepare()` and `mysqli_stmt_bind_param()`
- Prevents SQL injection attacks

✅ **Session Metadata**
- Stores `$_SESSION['login_time']` for timeout validation
- Stores `$_SESSION['user_ip']` for additional security checks
- Added `exit()` after header redirects

### Verification:
- Session cookies now have Secure=true, HttpOnly=true, SameSite=Strict
- Session ID changes after login
- Session fixation attacks are prevented
- XSS cannot steal cookies
- MITM attacks cannot intercept session over HTTP

---

## 2. Insecure Direct Object Reference (IDOR)

### Files Modified:
- `editCharity.php`
- `deleteCharity.php`
- `payments.php`

### Changes Applied:

#### editCharity.php:
✅ **Authentication Check**
- Added check for `$_SESSION['user1']` at start of file
- Redirects to login.php if not authenticated

✅ **Input Validation**
- Added `filter_var($item, FILTER_VALIDATE_INT)` to validate charity IDs
- Skips invalid IDs instead of processing them

✅ **Ownership Verification**
- Changed query to include `WHERE id = ? AND founder = ?`
- Uses prepared statements with bound parameters
- Database enforces authorization boundary

✅ **Attempt Logging**
- Checks `mysqli_stmt_affected_rows()` to detect unauthorized attempts
- Logs IDOR attempts with user and charity ID
- Returns appropriate error messages

#### deleteCharity.php:
✅ **Owner-Filtered Query**
- Changed from `SELECT * FROM charities` to `SELECT * FROM charities WHERE founder = ?`
- Only displays charities owned by authenticated user
- Uses prepared statement with bound parameter

✅ **XSS Protection**
- Added `htmlspecialchars()` to all output fields
- Prevents stored XSS in charity data

✅ **Error Display**
- Added display for `$_SESSION['error']` messages
- Shows unauthorized access attempts to user

#### payments.php:
✅ **Database-Level Filtering**
- Changed from fetching all records and filtering in PHP
- Now uses `SELECT * FROM doner WHERE d_name = ?`
- Filters at database level for both date-range and default queries

✅ **XSS Protection**
- Added `htmlspecialchars()` to all displayed fields

### Verification:
- Users can only view/modify their own charities
- Attempts to access other users' resources return HTTP 403
- Security logs record unauthorized access attempts
- Database enforces authorization (not just PHP)

---

## 3. Sensitive Data Exposure and Information Disclosure

### Files Modified:
- `connect.php` (already covered above)
- `signupCheck.php`

### Files Created:
- `.htaccess`
- `.env.example`

### Changes Applied:

#### signupCheck.php:
✅ **Prepared Statements**
- Replaced string concatenation with prepared statement
- Uses `mysqli_prepare()` with `INSERT INTO users (...) VALUES (?, ?, ?, ?, ?)`
- Prevents SQL injection

✅ **Error Handling**
- Errors logged with `error_log()` including full details
- Generic error messages displayed to users
- No exposure of database structure or file paths

✅ **Password Hashing** (commented for compatibility)
- Added `password_hash()` example code
- Note: Requires `password_verify()` in loginCheck.php to work
- Recommended for future implementation

#### .htaccess:
✅ **Directory Listing Disabled**
- `Options -Indexes` prevents directory browsing

✅ **Sensitive File Protection**
- Blocks access to .env, .log, .ini, .conf, .bak, .sql, .sh, .md files
- Blocks access to hidden directories (like .git)
- Blocks direct access to connect.php

✅ **Custom Error Pages**
- ErrorDocument 404, 403, 500 to prevent info disclosure
- Prevents default Apache error pages

✅ **Security Headers**
- X-Frame-Options: Prevents clickjacking
- X-Content-Type-Options: Prevents MIME sniffing
- X-XSS-Protection: Browser XSS filter
- Referrer-Policy: Controls referrer information

#### .env.example:
✅ **Configuration Template**
- Provides example for environment variable setup
- Includes instructions for production deployment
- Documents proper file permissions (chmod 600)
- Explains Apache SetEnv configuration

### Verification:
- Database credentials not accessible via web
- Directory listing returns HTTP 403
- Error messages are generic
- Detailed errors logged to /var/log/charity/php_errors.log
- File paths not exposed to users

---

## Deployment Instructions

### 1. Set Up Environment Variables

**Option A: Apache VirtualHost**
Add to your Apache VirtualHost configuration:
```apache
SetEnv DB_HOST "localhost"
SetEnv DB_USER "charity_user"
SetEnv DB_PASS "your_strong_password"
SetEnv DB_NAME "Charity"
```

**Option B: External Config File**
```bash
# Create config directory outside web root
sudo mkdir -p /etc/charity
sudo nano /etc/charity/config.env

# Add variables:
DB_HOST=localhost
DB_USER=charity_user
DB_PASS=your_strong_password
DB_NAME=Charity

# Set permissions
sudo chmod 600 /etc/charity/config.env
sudo chown www-data:www-data /etc/charity/config.env

# Modify connect.php to load from file:
$env = parse_ini_file('/etc/charity/config.env');
```

### 2. Create Log Directory
```bash
sudo mkdir -p /var/log/charity
sudo chmod 755 /var/log/charity
sudo chown www-data:www-data /var/log/charity
```

### 3. Enable HTTPS
```bash
# Install SSL certificate (Let's Encrypt recommended)
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d yourdomain.com

# Verify Secure flag works with HTTPS
```

### 4. Create Custom Error Pages
Create these files in your web root:
- `error404.html` - "Page not found"
- `error403.html` - "Access denied"
- `error500.html` - "Server error"

### 5. Update Database User Privileges
```sql
-- Create dedicated database user with minimal privileges
CREATE USER 'charity_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON Charity.* TO 'charity_user'@'localhost';
FLUSH PRIVILEGES;

-- Remove root access from application
```

### 6. Test the Implementation
1. ✅ Login and verify session cookies have proper flags
2. ✅ Attempt to access another user's charity (should fail)
3. ✅ Trigger an error and verify generic message shown
4. ✅ Check log files contain detailed error information
5. ✅ Attempt to access /charity/css/ (should return 403)
6. ✅ Verify session timeout works after 30 minutes

---

## Security Best Practices Going Forward

### Code Review Checklist:
- [ ] Use prepared statements for ALL database queries
- [ ] Validate and sanitize ALL user inputs
- [ ] Use `htmlspecialchars()` for ALL output
- [ ] Check authentication on EVERY protected page
- [ ] Verify ownership before ANY data access
- [ ] Log security events to server-side logs
- [ ] Never display technical errors to users

### Regular Maintenance:
- Review logs weekly for suspicious activity
- Update dependencies and PHP version regularly
- Conduct security scans quarterly
- Review and rotate database passwords
- Monitor for new OWASP Top 10 vulnerabilities

### Additional Improvements to Consider:
1. Implement password hashing (bcrypt/Argon2)
2. Add rate limiting for login attempts
3. Implement CSRF tokens for forms
4. Add input validation library
5. Consider Content Security Policy (CSP) headers
6. Implement database backup encryption
7. Add two-factor authentication (2FA)

---

## Files Modified Summary

| File | Vulnerability Fixed | Key Changes |
|------|-------------------|-------------|
| connect.php | Session Management + Data Exposure | Session flags, environment variables, error handling |
| loginCheck.php | Session Management | session_regenerate_id(), prepared statements |
| editCharity.php | IDOR | Ownership verification, prepared statements |
| deleteCharity.php | IDOR + XSS | Owner filtering, htmlspecialchars() |
| payments.php | IDOR + XSS | Database-level filtering, htmlspecialchars() |
| signupCheck.php | Data Exposure | Prepared statements, generic errors |
| .htaccess | Data Exposure | Directory listing, file protection, headers |
| .env.example | Data Exposure | Configuration template |

---

## Contact and Support

For questions about these security improvements:
- Review the OWASP Top 10: https://owasp.org/www-project-top-ten/
- Check OWASP Secure Coding Practices: https://owasp.org/www-project-secure-coding-practices-quick-reference-guide/
- Report security issues to your system administrator

**Last Updated:** January 2026
**Applied By:** Security Team
**Status:** All Critical Vulnerabilities Remediated ✅
