# API REFERENCE — DAILY IT Tasks

Complete API endpoint documentation for DAILY IT Tasks.

## Base URL
```
http://localhost/DAILY-TASKS/public/
```

## Authentication

All endpoints (except `/login.php`) require authentication. 

Session-based authentication:
```php
// Send credentials to login
POST /login.php
Content-Type: application/x-www-form-urlencoded

username=admin&password=SecurePassword123&csrf_token=xxx

// Response: Sets session cookie, redirects to dashboard
```

## Endpoints

### Authentication

#### Login
```
POST /login.php
Content-Type: application/x-www-form-urlencoded

username=admin
password=SecurePassword123
csrf_token=token_value

Response: 302 redirect to dashboard on success
```

#### Logout
```
GET /logout.php

Response: 302 redirect to login
Clears session, logs action
```

#### Change Password
```
POST /change_password.php
Content-Type: application/x-www-form-urlencoded

current_password=OldPassword123
new_password=NewPassword456
csrf_token=token_value

Response: Redirects to dashboard with success message
```

#### Forgot Password
```
GET /forgot_password.php?email=user@example.com

Response: HTML form with reset link (for demo)
```

#### Reset Password
```
POST /reset_password.php
Content-Type: application/x-www-form-urlencoded

token=abc123def456
password=NewPassword789
csrf_token=token_value

Response: Success message if token valid and not expired
```

---

### Tasks

#### List Tasks
```
GET /task_list.php?page=1&status=pending

Response: HTML list of tasks (role-based filtering)
- Admin: all tasks
- Supervisor: department tasks
- Employee: own tasks
```

#### View Task
```
GET /task_view.php?id=123

Response: HTML task detail page with attachments
Requires: owner, supervisor of dept, or admin
```

#### Create Task
```
POST /task_create.php
Content-Type: application/x-www-form-urlencoded

title=Complete Report
description=Prepare monthly report
task_date=2026-01-15
start_time=09:00
end_time=17:00
priority_id=2
status_id=1
category_id=1
cross_day=0
csrf_token=token_value

Response: Redirect to task_view with new task_id
Auto-generates: task_no (TASK-2026-XXXXXX), created_by
```

#### Edit Task
```
POST /task_edit.php?id=123
Content-Type: application/x-www-form-urlencoded

title=Updated Title
description=Updated description
status_id=2
priority_id=3
task_date=2026-01-20
start_time=10:00
end_time=15:00
notes=Updated notes
csrf_token=token_value

Response: Redirect back to task with success message
Requires: task owner or admin
```

#### Delete Task (Soft-Delete)
```
GET /task_delete.php?id=123

Response: 302 redirect to task_list
Sets: is_deleted = 1
Logs: delete_task action to audit_logs
Requires: task owner or admin
```

---

### Supervision & Reports

#### Supervision
```
GET /supervision.php?status=pending

Query parameters:
- status: pending, inprogress, overdue, completed

Response: HTML list of department tasks
Requires: Supervisor or Admin role
```

#### Reports
```
GET /reports.php?type=daily&date=2026-01-15

Query parameters:
- type: daily, weekly, monthly
- date: date string (YYYY-MM-DD)

Response: HTML report with statistics and task table
Requires: Supervisor or Admin role
```

#### Export
```
GET /export.php?type=daily&date=2026-01-15&fmt=csv

Query parameters:
- type: daily, weekly, monthly
- date: date string (YYYY-MM-DD)
- fmt: csv or xlsx

Response: File download (CSV or Excel format)
Requires: Supervisor or Admin role
```

---

### Users & Departments

#### List Users
```
GET /users.php?page=1

Response: HTML table of users with details
Requires: Admin role
```

#### Edit User
```
POST /user_edit.php?id=5
Content-Type: application/x-www-form-urlencoded

full_name=John Doe
email=john@example.com
role_id=2
department_id=1
status=1
csrf_token=token_value

Response: Redirect with success message
Requires: Admin role
```

#### List Departments
```
GET /departments.php

Response: HTML form and table of departments
Requires: Admin role
```

#### Add Department
```
POST /departments.php
Content-Type: application/x-www-form-urlencoded

action=add
name=Engineering
code=ENG
csrf_token=token_value

Response: Redirect with success message
```

#### Edit Department
```
POST /departments.php
Content-Type: application/x-www-form-urlencoded

action=edit
id=1
name=Engineering
code=ENG
is_active=1
csrf_token=token_value

Response: Redirect with success message
```

---

### File Management

#### Upload Attachment
```
POST /upload_attachment.php?task_id=123
Content-Type: multipart/form-data

file=[binary file data]

Response: HTML upload form with success message
Constraints: max 10MB, allowed MIME types only
Requires: task owner or admin
```

#### Download Attachment (via uploads.php proxy)
```
GET /uploads.php?id=456

Response: File download with proper MIME type
Security: Validates permission before download
Requires: task owner, supervisor, or admin
```

---

### Administration

#### Audit Logs
```
GET /audit_logs.php?page=1

Response: HTML table of audit log entries
Pagination: 50 per page
Requires: Admin role

Columns: User, Action, Object Type, Object ID, IP Address, Timestamp
```

#### Restore Tasks
```
GET /restore_tasks.php
POST /restore_tasks.php?restore=123

GET Response: HTML list of soft-deleted tasks
POST Response: Redirect after restoring task
Sets: is_deleted = 0
Requires: Admin role
```

#### Notifications
```
GET /notifications.php

Response: HTML list of user notifications
Requires: Authenticated user
```

#### Dashboard
```
GET /dashboard.php

Response: HTML dashboard with statistics
Statistics vary by role:
- Admin: all organization stats
- Supervisor: department stats
- Employee: personal stats
```

---

## Response Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 302 | Redirect (login required, form submit) |
| 403 | Forbidden (permission denied) |
| 404 | Not found |
| 500 | Server error |

## Response Formats

### HTML (Default)
```
Content-Type: text/html; charset=utf-8
Returns: HTML page with form or data display
```

### CSV (Export)
```
Content-Type: text/csv; charset=utf-8
Content-Disposition: attachment; filename="tasks_2026-01-15.csv"
Returns: CSV file for spreadsheet import
```

### XLSX (Export)
```
Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet
Content-Disposition: attachment; filename="tasks_2026-01-15.xlsx"
Returns: Excel file (actually CSV with xlsx extension for compatibility)
```

---

## Error Handling

### Missing Required Fields
```
Response: HTML form with error message
Redirect: Back to form with previous values preserved
```

### Authentication Failure
```
Response: 302 redirect to login.php
Sets: Flash message (session-based)
```

### Permission Denied
```
Response: HTTP 403
Body: "Forbidden"
Logs: Attempted unauthorized access to audit_logs
```

### Database Error
```
Response: HTTP 500 or error message on page
Logs: Full error to error.log file
```

---

## Rate Limiting

None currently implemented (can be added via audit_logs analysis).

Recommended for production:
- Max 10 login attempts per 15 minutes
- Max 100 API requests per user per hour

---

## Security Headers

Sent with all responses:
```
X-Content-Type-Options: nosniff
X-Frame-Options: SAMEORIGIN
X-XSS-Protection: 1; mode=block
Referrer-Policy: no-referrer-when-downgrade
Content-Security-Policy: default-src 'self'
```

---

## CSRF Protection

All POST/PUT/DELETE requests require valid CSRF token:

```php
// Get token
$token = csrf_token(); // from session

// Send with form
<form method="post">
    <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
</form>

// Token validation done automatically in verify_csrf_token()
```

---

## Database Schema Reference

Key tables for API usage:
- `users` (id, full_name, username, email, password_hash, role_id, department_id, status)
- `tasks` (id, task_no, title, description, user_id, status_id, priority_id, task_date, duration_minutes, is_deleted)
- `task_statuses` (id, name, color)
- `priorities` (id, name, severity)
- `audit_logs` (id, user_id, action, object_type, object_id, ip_address, created_at)

---

## Example: Complete Task Workflow

```bash
# 1. Login
curl -c cookies.txt \
  -d "username=admin&password=pass&csrf_token=xyz" \
  http://localhost/login.php

# 2. Create task
curl -b cookies.txt \
  -d "title=Report&task_date=2026-01-15&csrf_token=xyz" \
  http://localhost/task_create.php

# 3. Edit task (change status)
curl -b cookies.txt \
  -d "status_id=2&csrf_token=xyz" \
  http://localhost/task_edit.php?id=123

# 4. Upload file
curl -b cookies.txt \
  -F "file=@document.pdf" \
  http://localhost/upload_attachment.php?task_id=123

# 5. Generate report
curl -b cookies.txt \
  http://localhost/reports.php?type=daily&date=2026-01-15

# 6. Export report
curl -b cookies.txt \
  -o tasks.csv \
  http://localhost/export.php?type=daily&date=2026-01-15&fmt=csv

# 7. Logout
curl -b cookies.txt http://localhost/logout.php
```

---

**For additional information, see README.md or INSTALLATION.md**
