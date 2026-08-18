# TROUBLESHOOTING GUIDE — DAILY IT Tasks

Common issues and solutions.

## 🔴 Critical Issues

### Database Connection Failed

**Error:** "Database connection failed: SQLSTATE[HY000]"

**Causes & Solutions:**

1. **MySQL not running**
   ```bash
   # Windows/XAMPP
   - Open XAMPP Control Panel
   - Click "Start" next to MySQL
   
   # Linux
   sudo service mysql start
   ```

2. **Wrong credentials in config.php**
   ```php
   // Verify in config/config.php
   'db' => [
       'host'      => 'localhost',    // Should be localhost
       'name'      => 'daily_it_tasks', // Check database name exists
       'user'      => 'root',          // Verify MySQL user
       'password'  => '',              // Check password
   ],
   ```

3. **Database doesn't exist**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE daily_it_tasks CHARACTER SET utf8mb4;"
   
   # Verify
   mysql -u root -p -e "SHOW DATABASES;" | grep daily_it_tasks
   ```

4. **PHP PDO extension not installed**
   ```bash
   # Ubuntu/Debian
   sudo apt-get install php7.4-mysql
   sudo service apache2 restart
   
   # Windows: Verify in php.ini
   # Search for: extension=pdo_mysql
   # Remove semicolon if commented out
   ```

**Verification:**
```bash
php database/test_connection.php
# Should show: ✓ Connection successful
```

---

### Can't Login (Credentials Not Working)

**Error:** "Invalid username or password"

**Causes & Solutions:**

1. **Admin user doesn't exist**
   ```bash
   php scripts/create_admin.php
   # Create new admin user
   ```

2. **User account disabled**
   ```sql
   -- Check user status in database
   SELECT username, status FROM users WHERE username='admin';
   
   -- Re-enable if status=0
   UPDATE users SET status=1 WHERE username='admin';
   ```

3. **Password changed or forgotten**
   - Use password reset page: `/forgot_password.php`
   - Or reset via CLI:
   ```bash
   php scripts/create_admin.php
   # Specify same username to overwrite password
   ```

4. **Session not starting**
   - Check browser cookies enabled
   - Clear browser cache and cookies
   - Try different browser

**Verification:**
```sql
-- Verify admin user exists
SELECT id, full_name, username, status FROM users LIMIT 5;
```

---

### "Access Denied" on All Pages After Login

**Error:** "Forbidden" or permission check failing

**Causes & Solutions:**

1. **Role-permission issue**
   ```sql
   -- Verify user has correct role
   SELECT u.username, r.name FROM users u 
   LEFT JOIN roles r ON u.role_id = r.id 
   WHERE u.id = 1;
   
   -- Check roles exist
   SELECT * FROM roles;
   ```

2. **Session timeout**
   - Login again
   - Increase timeout in config.php:
   ```php
   'session_timeout' => 3600, // 1 hour instead of 30 minutes
   ```

3. **CSRF token invalid**
   - Clear browser cache and cookies
   - Log out and log in again

---

## ⚠️ Common Issues

### Tables Don't Exist

**Error:** "SQLSTATE[42S02]: Table 'daily_it_tasks.tasks' doesn't exist"

**Solution:**
```bash
# Import schema
mysql -u root -p daily_it_tasks < database/schema.sql

# Verify tables
mysql -u root -p -e "SHOW TABLES IN daily_it_tasks;"
# Should show 16 tables
```

---

### File Upload Fails

**Error:** "Upload failed" or "File type not allowed"

**Causes & Solutions:**

1. **Uploads directory doesn't exist**
   ```bash
   mkdir -p uploads/
   chmod 755 uploads/
   ```

2. **File size exceeds limit**
   - Default: 10 MB
   - Change in config.php:
   ```php
   'upload_max_size' => 20971520, // 20 MB
   ```

3. **MIME type not in allowed list**
   ```php
   // In config.php, add MIME type
   'allowed_mimes' => [
       'image/jpeg', 'image/png',
       'application/pdf',
       'application/vnd.ms-powerpoint', // Add if needed
   ],
   ```

4. **PHP upload limit**
   ```php
   // In php.ini
   upload_max_filesize = 20M
   post_max_size = 20M
   ```

---

### Tasks Not Showing in List

**Error:** Empty task list or "No tasks found"

**Causes & Solutions:**

1. **Role-based filtering hiding tasks**
   - Administrator: See all tasks
   - Supervisor: Only department tasks
   - Employee: Only own tasks
   - Solution: Create task as logged-in user

2. **Database has no tasks**
   ```sql
   SELECT COUNT(*) FROM tasks WHERE is_deleted = 0;
   
   -- Create test task via UI
   ```

3. **is_deleted flag filtering**
   - Soft-deleted tasks hidden by default
   - Restore via Admin → Restore Tasks page

---

### Export Returns Empty File

**Error:** Downloaded CSV/Excel file is empty

**Causes & Solutions:**

1. **No tasks for selected date range**
   - Verify task_date exists in database:
   ```sql
   SELECT task_date, COUNT(*) FROM tasks GROUP BY task_date;
   ```

2. **Role-based filtering**
   - Supervisor only exports department tasks
   - Employee only exports own tasks

3. **Database permissions**
   ```sql
   -- Verify user can read tasks table
   SELECT * FROM tasks LIMIT 1;
   ```

---

### Audit Logs Not Recording

**Error:** Audit log table empty or missing entries

**Causes & Solutions:**

1. **Audit log table missing**
   ```bash
   mysql -u root -p daily_it_tasks < database/schema.sql
   ```

2. **Code not calling audit function**
   - Check if create_audit_log() called after actions
   - Manually test:
   ```sql
   INSERT INTO audit_logs (user_id, action, object_type, object_id, ip_address)
   VALUES (1, 'test_action', 'task', 123, '127.0.0.1');
   ```

---

### Notifications Not Showing

**Error:** Notifications page empty or not updating

**Causes & Solutions:**

1. **Notifications table empty**
   ```sql
   SELECT * FROM notifications WHERE user_id = 1;
   ```

2. **Need to create notifications manually**
   - Currently notifications must be created by code
   - Consider adding notification trigger on task create:
   ```php
   // After creating task
   $ins = $pdo->prepare('INSERT INTO notifications (user_id, type, payload) VALUES (:u, :t, :p)');
   $ins->execute([':u' => $user_id, ':t' => 'task_assigned', ':p' => json_encode([...])]);
   ```

---

## 📋 Performance Issues

### Dashboard Loads Slowly

**Error:** Dashboard takes >2 seconds to load

**Solutions:**

1. **Check database query performance**
   ```sql
   -- Run and check execution time
   EXPLAIN SELECT COUNT(*) FROM tasks WHERE is_deleted = 0;
   
   -- Verify indexes exist
   SHOW INDEX FROM tasks;
   ```

2. **Add missing indexes**
   ```sql
   ALTER TABLE tasks ADD INDEX idx_is_deleted (is_deleted);
   ALTER TABLE tasks ADD INDEX idx_user_id (user_id);
   ALTER TABLE tasks ADD INDEX idx_status_id (status_id);
   ```

3. **Increase PHP memory**
   ```php
   // In php.ini
   memory_limit = 256M
   ```

4. **Enable query caching**
   ```sql
   -- In my.cnf
   query_cache_type = 1
   query_cache_size = 256M
   ```

---

### Reports Generation Timeout

**Error:** "Maximum execution time exceeded"

**Solutions:**

1. **Increase timeout**
   ```php
   // In config/bootstrap.php
   set_time_limit(300); // 5 minutes
   ```

2. **Optimize report query**
   ```sql
   -- Add appropriate indexes
   ALTER TABLE tasks ADD INDEX idx_task_date (task_date);
   ALTER TABLE tasks ADD INDEX idx_department_id (department_id);
   ```

3. **Limit report date range**
   - Split monthly into weekly reports
   - Cache previous reports

---

## 🔐 Security Issues

### "Suspicious SQL" Warning

**Issue:** SQL syntax error or unusual query pattern

**Solution:**

1. **Check for SQL injection attempt**
   ```php
   // Never do this:
   $sql = "SELECT * FROM tasks WHERE id = " . $_GET['id'];
   
   // Always use prepared statements:
   $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
   $stmt->execute([':id' => $_GET['id']]);
   ```

2. **Review audit logs**
   ```bash
   tail -f /path/to/logs/error.log
   grep -i "error" audit_logs
   ```

---

### "CSRF Token Invalid" on Form Submit

**Error:** Form submission rejected due to CSRF validation failure

**Causes & Solutions:**

1. **Session expired**
   - Log out and log in again

2. **Token not included in form**
   ```php
   // Always include CSRF token in forms
   <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
   ```

3. **Token mismatch**
   - Clear browser cookies
   - Clear browser cache
   - Try again

---

## 📞 Asking for Help

If you can't resolve an issue:

1. **Collect information**
   ```bash
   # PHP version
   php -v
   
   # MySQL version
   mysql -u root -p -e "SELECT VERSION();"
   
   # Recent errors
   tail -50 /var/log/php_errors.log
   tail -50 /var/log/apache2/error.log
   ```

2. **Check database integrity**
   ```bash
   php database/test_connection.php
   mysql -u root -p -e "CHECK TABLE daily_it_tasks.tasks;"
   ```

3. **Verify file permissions**
   ```bash
   ls -l public/
   ls -l uploads/
   ls -l logs/
   ```

4. **Look at audit logs**
   ```sql
   SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 20;
   ```

---

## ✅ Checklist Before Reporting Issue

- [ ] Database server is running
- [ ] PHP version is 7.4+
- [ ] All tables created (16 tables)
- [ ] Admin user created
- [ ] Config file exists at config/config.php
- [ ] Credentials in config.php are correct
- [ ] File permissions set correctly (755/644)
- [ ] Uploads directory exists and is writable
- [ ] Browser cookies enabled
- [ ] Cleared browser cache and cookies
- [ ] Checked error logs for specific errors

---

**For additional help, see README.md, INSTALLATION.md, or DEPLOYMENT.md**
