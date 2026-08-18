# DAILY IT Tasks — Professional Task Management System

> A comprehensive web-based task management system for multi-department organizations  
> Built with **PHP 7.4+**, **MySQL 5.7+**, **HTML5**, **CSS3**, **JavaScript**

## ✨ Features

- ✅ **Multi-User Role-Based Access** — Administrator, Supervisor, Employee
- ✅ **Complete Task Lifecycle** — Create, Execute, Review, Complete, Archive
- ✅ **Department Organization** — Organize tasks by department/team
- ✅ **Task Supervision** — Review and approve department tasks
- ✅ **Flexible Reporting** — Daily/Weekly/Monthly/Department/Employee reports
- ✅ **Excel Export** — Export tasks to CSV and Excel formats
- ✅ **File Attachments** — Secure task document uploads with audit trail
- ✅ **Audit Logging** — Complete action history for compliance
- ✅ **Soft Delete** — Archive tasks without losing data
- ✅ **Security Hardened** — SQL injection protection, CSRF tokens, password hashing

---

## 🚀 Quick Start (XAMPP/WAMP/Laragon)

### Step 1: Prepare Database
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE daily_it_tasks CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import schema and seed data
mysql -u root -p daily_it_tasks < database/schema.sql
mysql -u root -p daily_it_tasks < database/seeds.sql
```

### Step 2: Configure Application
```bash
# Copy sample config to active config
cp config/config.sample.php config/config.php

# Edit config/config.php with your database credentials
# (Use your text editor to update: db.host, db.user, db.password)
```

### Step 3: Create Admin User
```bash
php scripts/create_admin.php
# Follow prompts to enter admin credentials
```

### Step 4: Start Application
```
1. Copy folder to XAMPP/WAMP: C:\xampp\htdocs\DAILY-TASKS\
2. Point webroot to: C:\xampp\htdocs\DAILY-TASKS\public\
3. Open browser: http://localhost/DAILY-TASKS/public/
4. Login with admin credentials created in Step 3
```

### Step 5: Verify Setup (Optional)
```bash
# Test database connection
php database/test_connection.php

# OR visit in browser (shows status page)
http://localhost/DAILY-TASKS/setup.php
```

---

## 📁 Project Structure

```
DAILY-TASKS/
├── public/                    # Web-accessible folder (webroot)
│   ├── index.php             # → Redirects to dashboard
│   ├── dashboard.php         # 📊 Dashboard with statistics
│   ├── task_list.php         # 📋 Task listing (role-based)
│   ├── task_create.php       # ➕ Create new task
│   ├── task_view.php         # 👁️ View task details
│   ├── task_edit.php         # ✏️ Edit task
│   ├── task_delete.php       # 🗑️ Soft-delete task
│   ├── supervision.php       # 👀 Supervisor review panel
│   ├── reports.php           # 📈 Generate reports
│   ├── export.php            # 📥 CSV/Excel export
│   ├── departments.php       # 🏢 Manage departments (admin)
│   ├── users.php             # 👥 Manage users (admin)
│   ├── user_edit.php         # ✏️ Edit user (admin)
│   ├── audit_logs.php        # 📝 View audit trail (admin)
│   ├── restore_tasks.php     # ♻️ Restore deleted (admin)
│   ├── upload_attachment.php # 📎 Upload files to tasks
│   ├── notifications.php     # 🔔 View notifications
│   ├── change_password.php   # 🔑 Change password
│   ├── forgot_password.php   # 🔓 Request password reset
│   ├── reset_password.php    # 🔓 Reset with token
│   ├── login.php             # 🔐 Login form
│   ├── logout.php            # 🚪 Logout handler
│   └── assets/               # Static files
│       ├── css/style.css     # Responsive styling
│       └── js/app.js         # Client-side interactivity
│
├── config/
│   ├── config.sample.php     # ⚙️ Configuration template (copy to config.php)
│   └── bootstrap.php         # 🔧 Application initialization
│
├── includes/
│   ├── auth_middleware.php   # 🔐 Session & permission checks
│   ├── csrf.php              # 🛡️ CSRF token handling
│   ├── db.php                # 🗄️ Database helpers
│   ├── helpers.php           # 🔨 Utility functions
│   ├── layout.php            # 🎨 Template rendering
│   └── password_helpers.php  # 🔑 Password reset logic
│
├── src/Tasks/
│   └── TaskService.php       # 📌 Task business logic
│
├── database/
│   ├── schema.sql            # 🗄️ Database structure (16 tables)
│   ├── seeds.sql             # 📊 Reference data
│   └── test_connection.php   # ✅ Connectivity test
│
├── scripts/
│   └── create_admin.php      # 🔧 CLI admin creation
│
├── uploads/                  # 📁 Task attachments (outside webroot recommended)
├── .gitignore               # Git ignore rules
└── README.md                # This file
```

---

## 🔐 Security Features

| Feature | Protection |
|---------|-----------|
| **SQL Injection** | Prepared statements + parameterized queries |
| **XSS** | HTML escaping with `htmlspecialchars()` |
| **CSRF** | Session tokens verified on POST/PUT/DELETE |
| **Passwords** | bcrypt hashing via `password_hash()` |
| **Sessions** | 30-min idle timeout, httponly/samesite cookies |
| **File Upload** | Hashed filenames, MIME validation, size limits |
| **Unauthorized Access** | Role-based permission checks on all routes |
| **Audit Trail** | All actions logged with user/IP/timestamp |

---

## 👥 User Roles & Permissions

| Role | Permissions |
|------|-----------|
| **Administrator** | Full system access, manage users/departments, all reports, audit logs |
| **Supervisor** | Review department tasks, approve status changes, department reports |
| **Employee** | Create/manage own tasks, view history, upload attachments |

---

## 📊 Key Database Tables

| Table | Purpose |
|-------|---------|
| `users` | User accounts with role & department |
| `roles` | Administrator, Supervisor, Employee |
| `departments` | Organization divisions |
| `tasks` | Main task records (with TASK-2026-XXXXXX numbering) |
| `task_statuses` | Pending, In Progress, Completed, On Hold, Cancelled, Overdue |
| `priorities` | Low, Medium, High, Critical |
| `attachments` | Task files with secure download proxy |
| `audit_logs` | Complete action history |
| `notifications` | User notifications |
| `password_resets` | Time-limited password reset tokens |
| `counters` | Atomic task number generation |

---

## 📈 Reporting & Export

### Report Types
- 📅 **Daily** — All tasks for specific date
- 📆 **Weekly** — Last 7 days
- 📊 **Monthly** — All tasks in month
- 🏢 **Department** — Department-scoped
- 👤 **Employee** — Individual summary

### Export Formats
- 📄 **CSV** — Spreadsheet-compatible
- 📊 **Excel (XLSX)** — MS Excel format

---

## ⚙️ Configuration (config/config.php)

```php
$GLOBALS['config'] = [
    'db' => [
        'host'      => 'localhost',        // MySQL host
        'name'      => 'daily_it_tasks',   // Database name
        'user'      => 'root',             // MySQL user
        'password'  => '',                 // MySQL password
        'charset'   => 'utf8mb4',          // Character set
    ],
    'app' => [
        'url'               => 'http://localhost/',
        'session_timeout'   => 1800,       // 30 minutes
        'upload_max_size'   => 10485760,   // 10 MB
        'allowed_mimes' => [
            'image/jpeg', 'image/png', 'image/gif',
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ],
    ],
];
```

---

## 🧪 Troubleshooting

| Issue | Solution |
|-------|----------|
| **"Database connection failed"** | Verify credentials in `config/config.php`, ensure MySQL is running |
| **"Can't find table tasks"** | Import `database/schema.sql` and `database/seeds.sql` |
| **"Login doesn't work"** | Run `php scripts/create_admin.php` to create admin user |
| **"File upload fails"** | Check `uploads/` directory exists and is writable, verify file size/type |
| **"Session expires too quickly"** | Increase `session_timeout` in `config/config.php` |

---

## 📝 Notes

- ⚠️ **Never commit** `config/config.php` — it contains credentials
- 📌 Task numbers auto-generate as `TASK-2026-XXXXXX` format
- 🔄 Overnight tasks supported via `cross_day` flag
- 🗑️ Deleted tasks are soft-deleted (recoverable), never purged
- 🔐 All passwords must be 8+ characters
- 📁 Uploads stored outside webroot for security

---

## 📞 Support

### Common Tasks

**Create new department:**
1. Login as Administrator
2. Navigate to Admin → Departments
3. Enter name and code, click Add

**Add team member:**
1. Admin → Users → Add User
2. Assign role (Employee) and department
3. Share login credentials securely

**Generate report:**
1. Admin/Supervisor → Reports
2. Select report type (Daily/Weekly/Monthly)
3. Choose date range
4. Click "Export CSV" or "Export Excel"

**Review team tasks (Supervisor):**
1. Login as Supervisor
2. Navigate to Supervision → Review Tasks
3. Filter by status (Pending/In Progress/Completed)
4. Click task to view/approve

---

## 🎯 Project Completion Status

| Phase | Task | Status |
|-------|------|--------|
| 1 | Requirements Analysis | ✅ Complete |
| 2 | System Architecture | ✅ Complete |
| 3 | Database Design | ✅ Complete |
| 4 | UI & Authentication | ✅ Complete |
| 5 | Task Management (CRUD) | ✅ Complete |
| 6 | Dashboard & Statistics | ✅ Complete |
| 7 | Supervision & Review | ✅ Complete |
| 8 | Reports Generation | ✅ Complete |
| 9 | Excel Export | ✅ Complete |
| 10 | File Attachments | ✅ Complete |
| 11 | Notifications | ✅ Complete |
| 12 | Audit Logging | ✅ Complete |
| 13 | Department Management | ✅ Complete |
| 14 | Task Restoration | ✅ Complete |
| 15 | Documentation | ✅ Complete |

---

**Version**: 1.0.0  
**Last Updated**: 2026  
**Built With**: PHP 7.4+, MySQL 5.7+, HTML5, CSS3, JavaScript  
**License**: All Rights Reserved
