# DEPLOYMENT GUIDE — DAILY IT Tasks

Production deployment strategies for various hosting environments.

## 🚀 Quick Deployment Checklist

- [ ] Database created and seeded
- [ ] config/config.php configured with production credentials
- [ ] PHP version 7.4+ and MySQL 5.7+
- [ ] SSL/HTTPS enabled
- [ ] File uploads directory outside webroot
- [ ] Correct file permissions set (755/644)
- [ ] Admin user created
- [ ] Backups automated (daily)
- [ ] Error logging configured
- [ ] Security headers added (.htaccess)

---

## 📋 Pre-Deployment

### 1. Environment Preparation
```bash
# Test locally first
php database/test_connection.php
php scripts/create_admin.php

# Run basic checks
php -l public/*.php                    # Check syntax
find . -name "*.php" -exec php -l {} \; # Check all PHP
```

### 2. Database Backup
```bash
# Before deploying
mysqldump -u root -p daily_it_tasks > backup_2026-01-01.sql

# Verify backup
mysql -u root -p daily_it_tasks < backup_2026-01-01.sql
```

### 3. Code Review
```bash
# Ensure no debug code in production
grep -r "var_dump" .
grep -r "echo \$_" .
grep -r "DEBUG" .

# Remove any sample/test files
rm -f test_*.php
rm -f debug_*.php
```

---

## ☁️ Deployment to Shared Hosting

### Step 1: Upload Files
```bash
# Using FTP/SFTP
cd /path/to/DAILY-TASKS/
# Upload entire directory, excluding:
# - .git/
# - .gitignore
# - tests/
# - config/config.php (upload separately)
```

### Step 2: Configure Production
```bash
# Create and upload config/config.php with:
# - Production database host
# - Production database user
# - Strong production password
# - Production domain URL
```

### Step 3: Set Webroot
```
Hosting control panel:
1. Go to Addon Domains or Public HTML settings
2. Set document root to: /home/user/public_html/DAILY-TASKS/public/
3. If not available, upload to public_html and update folder permissions
```

### Step 4: Create .htaccess
Create `public/.htaccess`:
```apache
# Enable mod_rewrite
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Redirect HTTP to HTTPS
    RewriteCond %{HTTPS} !=on
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Prevent directory listing
    Options -Indexes
    
    # Disable access to sensitive files
    <FilesMatch "\.(env|json|lock|log|sql)$">
        Order allow,deny
        Deny from all
    </FilesMatch>
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "no-referrer-when-downgrade"
</IfModule>

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
</IfModule>
```

### Step 5: Database Import
```sql
-- Via phpMyAdmin:
1. Go to phpMyAdmin
2. Create database: daily_it_tasks
3. Import database/schema.sql
4. Import database/seeds.sql
5. Create user with password
6. Grant all privileges to user on database
```

### Step 6: Create Admin
```bash
# Via SSH (if available):
php scripts/create_admin.php

# Via Web Setup (no SSH):
1. Navigate to https://yourdomain.com/setup.php
2. Verify database connection
3. Follow setup wizard to create admin user
```

---

## 🐳 Docker Deployment

### Dockerfile
```dockerfile
FROM php:7.4-apache

# Install dependencies
RUN docker-php-ext-install pdo pdo_mysql

# Enable mod_rewrite
RUN a2enmod rewrite

# Copy application
COPY . /var/www/html/

# Set document root
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Set permissions
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80
```

### docker-compose.yml
```yaml
version: '3.8'

services:
  web:
    build: .
    ports:
      - "80:80"
    environment:
      - MYSQL_HOST=db
      - MYSQL_DATABASE=daily_it_tasks
      - MYSQL_USER=dailyit
      - MYSQL_PASSWORD=SecurePassword123
    depends_on:
      - db
    volumes:
      - ./uploads:/var/www/html/uploads

  db:
    image: mysql:5.7
    environment:
      - MYSQL_DATABASE=daily_it_tasks
      - MYSQL_USER=dailyit
      - MYSQL_PASSWORD=SecurePassword123
      - MYSQL_ROOT_PASSWORD=RootPassword123
    volumes:
      - ./database/schema.sql:/docker-entrypoint-initdb.d/01-schema.sql
      - ./database/seeds.sql:/docker-entrypoint-initdb.d/02-seeds.sql
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

### Deploy with Docker
```bash
# Build and start
docker-compose up -d

# Create admin user
docker-compose exec web php scripts/create_admin.php

# Access application
# http://localhost/public/
```

---

## 🔄 Automated Backups

### Linux Cron Job (Daily Backup)
```bash
# Edit crontab
crontab -e

# Add daily backup at 2 AM
0 2 * * * mysqldump -u root -p'password' daily_it_tasks > /backups/daily_it_tasks_$(date +\%Y-\%m-\%d).sql

# Cleanup old backups (keep last 30 days)
0 3 * * * find /backups -name "daily_it_tasks_*.sql" -mtime +30 -delete
```

### Cloud Backup (AWS S3)
```bash
#!/bin/bash
# backup.sh

BACKUP_FILE="/tmp/daily_it_backup_$(date +%Y%m%d_%H%M%S).sql"
S3_BUCKET="s3://my-backups/daily-it/"

# Create backup
mysqldump -u root -p$DB_PASSWORD daily_it_tasks > $BACKUP_FILE

# Upload to S3
aws s3 cp $BACKUP_FILE $S3_BUCKET

# Clean local
rm $BACKUP_FILE

echo "Backup completed at $(date)"
```

---

## 📊 Performance Tuning

### 1. Database Optimization
```sql
-- Add indexes for frequently queried columns
ALTER TABLE tasks ADD INDEX idx_user_id (user_id);
ALTER TABLE tasks ADD INDEX idx_department_id (department_id);
ALTER TABLE tasks ADD INDEX idx_status_id (status_id);
ALTER TABLE tasks ADD INDEX idx_task_date (task_date);
ALTER TABLE tasks ADD INDEX idx_is_deleted (is_deleted);

-- Analyze queries
EXPLAIN SELECT * FROM tasks WHERE user_id = 1;
```

### 2. PHP Configuration (php.ini)
```ini
; Memory limits
memory_limit = 256M
max_execution_time = 60
max_input_time = 60

; Session management
session.cookie_secure = On
session.cookie_httponly = On
session.gc_maxlifetime = 1800

; Logging
log_errors = On
error_log = /var/log/php_errors.log
```

### 3. MySQL Configuration (my.cnf)
```ini
[mysqld]
max_connections = 100
query_cache_size = 256M
key_buffer_size = 256M
thread_cache_size = 8
innodb_buffer_pool_size = 1G
innodb_flush_log_at_trx_commit = 2
```

### 4. Caching Strategy
```php
// In config/bootstrap.php
// Add Redis/Memcached for session caching (advanced)

// Or simple file-based caching for dashboard stats:
$cache_file = '/tmp/dashboard_stats.cache';
$cache_ttl = 300; // 5 minutes

if (file_exists($cache_file) && (time() - filemtime($cache_file)) < $cache_ttl) {
    $stats = json_decode(file_get_contents($cache_file), true);
} else {
    // Fetch fresh stats
    // $stats = ...
    file_put_contents($cache_file, json_encode($stats));
}
```

---

## 🔐 Security Hardening

### .htaccess Security Rules
```apache
# Prevent access to sensitive files
<FilesMatch "\.(env|json|lock|log|sql)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# Block common attack patterns
RewriteCond %{QUERY_STRING} (union|select|insert|update|delete|drop|exec|create|alter)
RewriteRule .* - [F]
```

### PHP Security Headers
```php
// In public/index.php or bootstrap.php
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer-when-downgrade');
header('Content-Security-Policy: default-src \'self\'');
```

### Disable PHP Info
```bash
# Remove or restrict access to phpinfo()
find . -name "*phpinfo*" -delete
find . -name "*adminer*" -delete
```

---

## 📈 Monitoring & Logging

### Application Logs
```php
// Log all errors to file instead of screen
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Log to file
file_put_contents(__DIR__ . '/../logs/app.log', 
    date('Y-m-d H:i:s') . ' - Error message' . PHP_EOL, 
    FILE_APPEND);
```

### Monitor Key Metrics
```bash
# Database connections
mysql -e "SHOW PROCESSLIST;"

# Disk usage
du -sh uploads/
du -sh logs/

# PHP errors
tail -f /var/log/php_errors.log

# Web server
tail -f /var/log/apache2/error.log
tail -f /var/log/apache2/access.log
```

---

## 🔄 Update & Maintenance

### Backup Before Updating
```bash
# Full backup
tar -czf backup_full_$(date +%Y%m%d).tar.gz .
mysqldump -u root -p daily_it_tasks > backup_db_$(date +%Y%m%d).sql

# Keep 7 days of backups
find . -name "backup_full_*.tar.gz" -mtime +7 -delete
```

### Database Migrations
```bash
# When adding new tables/columns, create migration:
# database/migrations/001_add_new_feature.sql

# Apply migration:
mysql -u root -p daily_it_tasks < database/migrations/001_add_new_feature.sql
```

---

## ✅ Post-Deployment Verification

```bash
# 1. Test login
curl -L http://yourdomain.com/ --cookie-jar cookies.txt --data "username=admin&password=..."

# 2. Test file upload
curl -F "file=@test.pdf" http://yourdomain.com/upload_attachment.php

# 3. Monitor error logs
tail -f /path/to/logs/error.log

# 4. Check database integrity
SHOW TABLE STATUS FROM daily_it_tasks;
CHECK TABLE tasks;

# 5. Verify backups
ls -lh /backups/daily_it_*.sql
```

---

**Deployment successful! Monitor system regularly for security and performance.**
