# INSTALLATION GUIDE — DAILY IT Tasks

Complete step-by-step installation guide for all environments.

## 🖥️ Local Development (XAMPP/WAMP/Laragon)

### Prerequisites
- PHP 7.4 or higher with PDO extension
- MySQL 5.7 or higher
- XAMPP, WAMP, or Laragon installed

### Installation Steps

#### Step 1: Extract Project
```bash
# Extract to XAMPP/WAMP directory
cd C:\xampp\htdocs\
# Copy DAILY-TASKS folder here
```

#### Step 2: Create Database
```bash
# Open MySQL command line or phpMyAdmin
# Create database
CREATE DATABASE daily_it_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Or via command line:
mysql -u root -p -e "CREATE DATABASE daily_it_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema
mysql -u root -p daily_it_tasks < database/schema.sql

# Import seed data
mysql -u root -p daily_it_tasks < database/seeds.sql
```

#### Step 3: Configure Application
```bash
# Copy configuration template
cp config/config.sample.php config/config.php

# Edit config/config.php with your database credentials:
# - db.host: localhost
# - db.user: root (or your MySQL user)
# - db.password: your MySQL password
# - app.url: http://localhost/DAILY-TASKS/
```

#### Step 4: Configure Webserver

**XAMPP:**
1. Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/DAILY-TASKS/public"
    ServerName localhost
</VirtualHost>
```
3. Restart Apache in XAMPP Control Panel

**WAMP:**
1. Right-click WAMP icon → Add Virtual Host
2. Set folder path to: `C:\wamp\www\DAILY-TASKS\public`
3. Set domain: `localhost`

**Laragon:**
1. Drop `DAILY-TASKS` folder in `C:\laragon\www\`
2. Right-click Laragon → Quick app → Create Laravel app
3. Select folder and create

#### Step 5: Create Admin User
```bash
# From project root directory
php scripts/create_admin.php

# Follow prompts:
# Full Name: John Doe
# Username: admin
# Email: admin@example.com
# Password: SecurePassword123
```

#### Step 6: Access Application
```
Open browser: http://localhost/DAILY-TASKS/public/
Login with: admin / SecurePassword123
```

#### Step 7: Verify Setup (Optional)
```bash
# Test database connection
php database/test_connection.php

# Visit setup page in browser:
http://localhost/DAILY-TASKS/setup.php
```

---

## 🐧 Linux/macOS Setup

### Prerequisites
```bash
# Ubuntu/Debian
sudo apt-get install php7.4-cli php7.4-mysql php7.4-curl php7.4-gd php7.4-mbstring
sudo apt-get install mysql-server

# macOS (via Homebrew)
brew install php@7.4 mysql
```

### Installation Steps
```bash
# 1. Extract project to web directory
cd /var/www/html/
sudo chown -R $USER:$USER .

# 2. Create database
mysql -u root -p < DAILY-TASKS/database/schema.sql
mysql -u root -p < DAILY-TASKS/database/seeds.sql

# 3. Configure
cd DAILY-TASKS
cp config/config.sample.php config/config.php
# Edit config/config.php with your DB credentials

# 4. Create admin
php scripts/create_admin.php

# 5. Set permissions
chmod -R 755 public/
chmod -R 755 uploads/
chmod -R 755 logs/

# 6. Access via browser
# http://localhost/DAILY-TASKS/public/
```

---

## ☁️ Production Deployment (Shared Hosting)

### Prerequisites
- Hosting with PHP 7.4+, MySQL 5.7+
- SSH access or File Manager
- Ability to set document root

### Step-by-Step

#### 1. Upload Files
```bash
# Via FTP or File Manager
# Upload all files to your hosting account
# Ensure public/ is set as document root / webroot
```

#### 2. Create Database
```sql
-- Via phpMyAdmin or hosting control panel
CREATE DATABASE daily_it_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dailyit_user'@'localhost' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON daily_it_tasks.* TO 'dailyit_user'@'localhost';
FLUSH PRIVILEGES;

-- Import schema and seeds:
-- Via phpMyAdmin > Import tab, select schema.sql
-- Then import seeds.sql
```

#### 3. Configure Application
```bash
# Via FTP or SSH
cd config/
cp config.sample.php config.php

# Edit config.php:
# db.host: localhost (or hosting provider's host)
# db.user: dailyit_user
# db.password: StrongPassword123!
# app.url: https://yourdomain.com/
```

#### 4. Permissions
```bash
# Via SSH (if available)
chmod 755 public/
chmod 755 public/assets/
chmod 755 public/assets/css/
chmod 755 public/assets/js/
chmod -R 755 uploads/
chmod -R 755 logs/

# Via FTP: Set all directories to 755, files to 644
```

#### 5. Create Admin User
```bash
# Via SSH
php scripts/create_admin.php

# Via Web Setup:
# Visit: https://yourdomain.com/setup.php
```

#### 6. SSL Certificate
```bash
# Request free SSL via hosting control panel
# Update config.php app.url to use https://
```

#### 7. Verify Installation
```
Visit: https://yourdomain.com/
Login with admin credentials
```

---

## 🔒 Production Security Checklist

- [ ] Set strong database password (20+ chars, mixed case/numbers/symbols)
- [ ] Create unique admin user (not "admin")
- [ ] Enable HTTPS/SSL on domain
- [ ] Set files outside webroot (uploads, logs, config)
- [ ] Disable directory listing (.htaccess: Options -Indexes)
- [ ] Set file permissions: dirs 755, files 644
- [ ] Regular database backups (daily)
- [ ] Monitor audit logs for suspicious activity
- [ ] Keep PHP and MySQL updated
- [ ] Use strong session timeout (30 min default)

---

## 🔧 Configuration Reference

### Database (config/config.php)
```php
'db' => [
    'host'      => 'localhost',      // or IP address
    'name'      => 'daily_it_tasks',  // database name
    'user'      => 'root',            // mysql user
    'password'  => '',                // mysql password
    'charset'   => 'utf8mb4',         // character set
],
```

### Application Settings
```php
'app' => [
    'url'               => 'http://localhost/',
    'session_timeout'   => 1800,       // 30 minutes (seconds)
    'upload_max_size'   => 10485760,   // 10 MB (bytes)
    'allowed_mimes' => [
        'image/jpeg', 'image/png', 'image/gif',
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ],
],
```

---

## 🆘 Troubleshooting

### "Database connection failed"
1. Verify MySQL is running
2. Check credentials in config.php
3. Verify database exists: `SHOW DATABASES;`
4. Test connection: `php database/test_connection.php`

### "Fatal error: Call to undefined function mysqli_connect()"
- Install PHP MySQL extension: `apt-get install php7.4-mysql`
- Restart web server

### "Can't write to uploads folder"
1. Check folder exists: `mkdir -p uploads/`
2. Set permissions: `chmod 755 uploads/`
3. Check webserver user owns directory

### "Login doesn't work"
1. Create admin: `php scripts/create_admin.php`
2. Check cookies enabled in browser
3. Verify session directory writable: `php -r "echo sys_get_temp_dir();"`

### "Uploaded files can't download"
1. Verify uploads.php exists in public/
2. Check file path in config.php
3. Verify file exists in uploads/ directory

---

## 📊 Database Import Verification

After importing schema and seeds, verify tables exist:

```sql
-- Should show 16 tables
SHOW TABLES IN daily_it_tasks;

-- Verify seed data
SELECT * FROM roles;           -- Should show 3 roles
SELECT * FROM task_statuses;   -- Should show 6 statuses
SELECT * FROM priorities;      -- Should show 4 priorities
```

---

## 🚀 Next Steps

1. ✅ Login to application
2. ✅ Change admin password (Account → Change Password)
3. ✅ Create departments (Admin → Departments)
4. ✅ Add team members (Admin → Users)
5. ✅ Create first task (Dashboard → Create Task)
6. ✅ Test reporting (Reports → Generate Report)

---

**For support or issues, check the README.md or contact system administrator.**
