# QUICK START — DAILY IT Tasks

⚡ Get the project running in 5 minutes!

## 🎯 Quick Setup (XAMPP/WAMP)

### 1️⃣ Copy Project
```bash
Copy folder to: C:\xampp\htdocs\DAILY-TASKS\
```

### 2️⃣ Create Database
```bash
# Open Command Prompt
mysql -u root -p < C:\xampp\htdocs\DAILY-TASKS\database\schema.sql
mysql -u root -p < C:\xampp\htdocs\DAILY-TASKS\database\seeds.sql
```

### 3️⃣ Configure
```bash
Copy: config/config.sample.php → config/config.php
Edit config/config.php:
  db.host: localhost
  db.user: root
  db.password: (leave empty or enter your MySQL password)
```

### 4️⃣ Create Admin
```bash
# Open Command Prompt in project folder
php scripts/create_admin.php

# Enter: Full Name, Username, Email, Password
```

### 5️⃣ Open in Browser
```
http://localhost/DAILY-TASKS/public/
Login with admin credentials created in Step 4
```

---

## 🎓 First Steps

1. **Login** with your admin account
2. **Create Department:** Admin → Departments → Add Engineering
3. **Add Employee:** Admin → Users → Add User (select Employee role)
4. **Create Task:** Dashboard → Create Task
5. **Generate Report:** Reports → Daily
6. **Export:** Reports → Export CSV

---

## 📁 Key Files

| File | Purpose |
|------|---------|
| `public/index.php` | Start here → Dashboard |
| `config/config.php` | Database settings |
| `database/schema.sql` | Database structure |
| `scripts/create_admin.php` | Create admin user |
| `setup.php` | Verify installation |

---

## ⚡ Common Tasks

### Create New Department
1. Login as Admin
2. Admin → Departments
3. Enter name: "Sales"
4. Click "Add"

### Add Team Member
1. Admin → Users → Add User
2. Name: John Doe
3. Username: johndoe
4. Email: john@company.com
5. Role: Employee
6. Department: Sales
7. Click "Save"

### Create Task
1. Dashboard → Create Task
2. Title: Complete Report
3. Date: 2026-01-20
4. Start: 09:00
5. End: 17:00
6. Priority: High
7. Click "Create"

### Review Team Tasks (Supervisor)
1. Login as Supervisor
2. Supervision → Review Tasks
3. Click task to view
4. Change status and add notes

### Generate Report
1. Reports → Generate Report
2. Type: Daily
3. Date: 2026-01-20
4. Click "Export CSV" or "Export Excel"

---

## 🔑 Login Credentials

**Demo Admin Account** (create via Step 4):
- Username: `admin`
- Password: `(whatever you set)`

**Demo Users** (create via Admin → Users):
- Role: Employee or Supervisor
- Department: Sales, Engineering, etc.

---

## 🆘 If Something Goes Wrong

### Database Error?
```bash
php database/test_connection.php
```

### Can't Login?
```bash
php scripts/create_admin.php
# Create admin again
```

### Files Not Found?
```
Verify: C:\xampp\htdocs\DAILY-TASKS\public\
All files should be visible
```

### Detailed Help
See [README.md](README.md) or [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

---

## 📖 Full Documentation

- **Setup:** [INSTALLATION.md](INSTALLATION.md)
- **Deploy:** [DEPLOYMENT.md](DEPLOYMENT.md)
- **Features:** [FEATURES.md](FEATURES.md)
- **API:** [API.md](API.md)
- **Issues:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

---

**That's it! You're ready to use DAILY IT Tasks!** 🎉

Questions? Check the full [README.md](README.md) or [INSTALLATION.md](INSTALLATION.md).
