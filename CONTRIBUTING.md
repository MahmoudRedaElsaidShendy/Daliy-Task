# CONTRIBUTING GUIDE — DAILY IT Tasks

Guidelines for contributing to DAILY IT Tasks development.

## 📋 Before You Start

1. Read [README.md](README.md) for project overview
2. Review [FEATURES.md](FEATURES.md) for current capabilities
3. Check [INSTALLATION.md](INSTALLATION.md) for setup

---

## 🎯 Development Workflow

### 1. Set Up Development Environment
```bash
# Clone or download project
cd DAILY-TASKS

# Create config
cp config/config.sample.php config/config.php

# Edit config.php with local database credentials
```

### 2. Create Database
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seeds.sql
```

### 3. Create Admin User
```bash
php scripts/create_admin.php
```

### 4. Test Application
```bash
# Visit http://localhost/DAILY-TASKS/public/
# Verify all features work
```

---

## 🔧 Code Style & Standards

### PHP Standards
```php
// ✅ Good
$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute([':id' => $user_id]);

// ❌ Avoid
$user_id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysql_query($sql);
```

### Security Requirements
- ✅ Always use prepared statements
- ✅ Escape output with `htmlspecialchars()`
- ✅ Validate CSRF tokens
- ✅ Hash passwords with `password_hash()`
- ✅ Log security-relevant actions
- ❌ Never use concatenation in SQL
- ❌ Never trust user input
- ❌ Never commit config.php

### Database Changes
```sql
-- ✅ Good: Prepared statement
$stmt = $pdo->prepare('INSERT INTO tasks (title, user_id) VALUES (:t, :u)');
$stmt->execute([':t' => $title, ':u' => $user_id]);

-- ❌ Avoid: String concatenation
$sql = "INSERT INTO tasks (title, user_id) VALUES ('$title', $user_id)";
```

### File Organization
```
public/         → Web-accessible pages
includes/       → Shared functions and middleware
src/            → Business logic and services
database/       → Schema and migrations
config/         → Configuration (not committed)
assets/         → CSS and JavaScript
```

---

## 🐛 Bug Reporting

### Report Template
```markdown
**Title:** Brief description

**Environment:**
- PHP version: 7.4
- MySQL version: 5.7
- OS: Windows 10

**Steps to Reproduce:**
1. Login as admin
2. Create task
3. Navigate to reports

**Expected Behavior:**
Report should generate

**Actual Behavior:**
Shows error message

**Error Message:**
[Paste exact error]

**Logs:**
[Paste relevant log entries]
```

---

## ✨ Feature Development

### Adding a New Feature

1. **Plan**
   - Document feature requirements
   - Design database schema changes
   - Plan UI/UX flow

2. **Implement**
   - Create database changes
   - Build backend logic
   - Create PHP pages/forms
   - Add CSS styling
   - Add JavaScript interactivity

3. **Secure**
   - Add prepared statements
   - Add CSRF tokens
   - Add input validation
   - Add permission checks
   - Add audit logging

4. **Test**
   - Test in all user roles
   - Test edge cases
   - Test error scenarios
   - Security test

5. **Document**
   - Update README.md
   - Update FEATURES.md
   - Update API.md
   - Update CHANGELOG.md

### Example: Add "Export PDF" Feature

1. **Database:** None needed (use existing attachments)

2. **Backend (public/export_pdf.php):**
```php
<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/auth_middleware.php';

if (!is_logged_in()) { header('Location: login.php'); exit; }

$type = $_GET['type'] ?? 'daily';
$date = $_GET['date'] ?? date('Y-m-d');

// Generate PDF (use library like TCPDF)
// Return file with proper headers
?>
```

3. **Frontend (reports.php update):**
```php
<a href="export_pdf.php?type=<?php echo $type; ?>&date=<?php echo $date; ?>">
    Export PDF
</a>
```

4. **Security:**
   - Check role permissions
   - Validate date input
   - Log PDF export action

5. **Testing:**
   - Test as Admin (see all)
   - Test as Supervisor (dept only)
   - Test as Employee (own only)
   - Verify PDF content

6. **Documentation:**
   - Add to FEATURES.md
   - Add to API.md
   - Update CHANGELOG.md

---

## 🧪 Testing Guidelines

### Unit Tests
```bash
# Run all tests
./vendor/bin/phpunit tests/

# Run specific test
./vendor/bin/phpunit tests/TaskServiceTest.php
```

### Manual Testing Checklist
- [ ] Feature works for admin role
- [ ] Feature works for supervisor role
- [ ] Feature works for employee role
- [ ] Error handling works
- [ ] No SQL errors in logs
- [ ] No PHP warnings/notices
- [ ] Database changes persisted
- [ ] Audit log recorded

### Security Testing
- [ ] SQL injection attempts blocked
- [ ] XSS attempts blocked
- [ ] CSRF token validated
- [ ] Unauthorized access denied
- [ ] File uploads validated
- [ ] Session timeout works

---

## 📝 Code Review Checklist

Before submitting changes:

- [ ] Code follows PHP standards
- [ ] All SQL uses prepared statements
- [ ] All output escaped with htmlspecialchars()
- [ ] CSRF tokens used where needed
- [ ] Permission checks included
- [ ] Audit logging added
- [ ] Error handling implemented
- [ ] No sensitive data in logs
- [ ] Documentation updated
- [ ] Tests pass
- [ ] No PHP notices/warnings
- [ ] Database migration included (if needed)

---

## 🚀 Deployment Checklist

Before pushing to production:

- [ ] All code reviewed
- [ ] All tests passing
- [ ] Database backup created
- [ ] Migration tested locally
- [ ] Backup verified restorable
- [ ] Deployment plan documented
- [ ] Rollback plan defined
- [ ] Monitoring configured
- [ ] Security audit passed
- [ ] Performance acceptable

---

## 📚 Documentation Standards

### Update These Files
- **README.md** → Overview changes
- **FEATURES.md** → New features added
- **API.md** → New endpoints
- **INSTALLATION.md** → New dependencies
- **CHANGELOG.md** → Version history
- **TROUBLESHOOTING.md** → New issues

### Documentation Format
```markdown
## Feature Name

**What it does:**
Brief description

**How to use:**
Step-by-step instructions

**Example:**
Code or screenshot

**Requirements:**
Dependencies or prerequisites

**Related:**
Links to related features
```

---

## 🔄 Git Workflow

### Branch Naming
```
feature/task-attachments
bugfix/login-validation
docs/api-documentation
```

### Commit Messages
```
✨ Add feature: export to PDF

- Add PDF export button to reports page
- Create export_pdf.php handler
- Validate permissions and audit log
- Update FEATURES.md documentation

Fixes #123
```

### Files to Never Commit
```
config/config.php
uploads/*
logs/*
*.log
.env
.DS_Store
```

---

## 🤝 Getting Help

### Resources
- **Questions:** Check README.md and documentation
- **Issues:** See TROUBLESHOOTING.md
- **Technical:** Review API.md and FEATURES.md
- **Setup:** Follow INSTALLATION.md

### Contact
- Documentation: See docs/ folder
- Issues: Check GitHub Issues
- Discussion: See Discussion forum

---

## 📋 Roadmap

### Planned Features
- Email notifications
- Task comments/collaboration
- Two-factor authentication
- REST API
- Mobile app
- Advanced search
- Task templates
- Recurring tasks

### Contributing to Roadmap
1. Check planned features
2. Pick a feature
3. Fork/branch
4. Implement
5. Test thoroughly
6. Submit for review
7. Merge and deploy

---

## ✅ Contribution Recognition

Contributors will be:
- Added to CHANGELOG.md
- Thanked in README.md
- Recognized in release notes
- Invited to future planning

---

## 📞 Questions?

- Read [README.md](README.md)
- Check [INSTALLATION.md](INSTALLATION.md)
- See [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- Review [API.md](API.md)
- Study [FEATURES.md](FEATURES.md)

---

**Thank you for contributing to DAILY IT Tasks!** 🙏
