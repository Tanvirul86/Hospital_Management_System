# 🚀 COMPLETE SETUP GUIDE

## 5-MINUTE COMPLETE SETUP

### ⚙️ Step 1: Start XAMPP (1 minute)

1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Wait for both to show green ✓

---

### 🗄️ Step 2: Setup Database (2 minutes)

**Option A: Automatic Setup (Recommended)**
```
1. Open browser
2. Go to: http://localhost/Hospital/setup_database.php
3. Click "Check Setup" button
4. Click "Create Database & Tables"
5. Wait for success message ✓
```

**Option B: Manual Setup**
```
1. Open MySQL Workbench or phpMyAdmin
2. Open database.sql file
3. Execute all SQL statements
4. Database created ✓
```

---

### 🚑 Step 3: Add Ambulance Data (1 minute)

```
1. Go to: http://localhost/Hospital/ambulance_setup.php
2. Click "Add Sample Ambulances" ✓
3. Click "Add Sample Drivers" ✓
4. You should see 5+ ambulances and 4+ drivers listed
```

---

### 👤 Step 4: Login & Test (1 minute)

**Admin Login:**
```
URL: http://localhost/Hospital/login.php
Email: admin@hospital.com
Password: admin123
```

**Test Patient Feature:**
1. Create new patient account (Register link)
2. Dashboard → Ambulance tab
3. Request ambulance with Emergency priority
4. Submit ✓

**Test Admin Feature:**
1. Login as admin
2. Dashboard → Ambulance tab
3. See patient's request
4. Click "Assign" → Select ambulance & driver
5. Status changes to "Assigned" ✓

---

## 📁 SETUP FILES CREATED

```
✓ setup_database.php              ← START HERE!
✓ test_database_connection.php    ← Tests connection
✓ execute_database_setup.php      ← Runs database setup
✓ database.sql                    ← SQL schema (used by above)
```

---

## 🎯 WHAT HAPPENS IN EACH STEP

### setup_database.php does:
1. Shows beautiful setup interface
2. Checks PHP version ✓
3. Tests MySQL connection
4. Shows if database exists
5. One-click database creation
6. Real-time log display
7. Success/error messages
8. Links to next steps

### test_database_connection.php does:
1. Connects to MySQL
2. Checks if database exists
3. Counts tables
4. Returns JSON response

### execute_database_setup.php does:
1. Connects to MySQL
2. Drops old database (if exists)
3. Creates new database
4. Runs all SQL from database.sql
5. Creates all tables
6. Inserts sample data
7. Returns success/error status

---

## ✅ VERIFICATION CHECKLIST

After setup, verify everything:

```sql
-- Open phpMyAdmin and run these:

-- Check if database exists
SHOW DATABASES LIKE 'hospital_management';

-- Check tables
USE hospital_management;
SHOW TABLES;

-- Check ambulances (should show 3+)
SELECT COUNT(*) FROM ambulance;

-- Check drivers (should show 4+)
SELECT COUNT(*) FROM ambulance_driver;

-- Check users (should show admin)
SELECT COUNT(*) FROM user;
```

---

## 🐛 TROUBLESHOOTING

### Problem: "Connection Error"
```
Solution:
1. Check Apache is running (green in XAMPP)
2. Check MySQL is running (green in XAMPP)
3. Restart both services
4. Refresh browser page
```

### Problem: "Database file not found"
```
Solution:
1. Make sure database.sql exists in Hospital folder
2. Check file is not named database.txt
3. File should be in: C:\xampp\htdocs\Hospital\database.sql
```

### Problem: "Permission denied"
```
Solution:
1. Right-click XAMPP → Run as Administrator
2. Check MySQL user is 'root' with no password
3. Update config.php if using different credentials
```

### Problem: "Tables not created"
```
Solution:
1. Check error message in log box
2. Manually run database.sql in phpMyAdmin
3. Check if SQL syntax is valid
```

---

## 🔧 CONFIG IF NEEDED

If your MySQL setup is different, edit:
```
File: includes/config.php

Change these lines:
define('DB_HOST', 'localhost');      // Your host
define('DB_USER', 'root');            // Your username
define('DB_PASS', '');                // Your password
define('DB_NAME', 'hospital_management');  // Your db name
```

---

## 📞 QUICK LINKS

```
Setup Database:     http://localhost/Hospital/setup_database.php
Ambulance Setup:    http://localhost/Hospital/ambulance_setup.php
Main Login:         http://localhost/Hospital/login.php
Admin Dashboard:    http://localhost/Hospital/dashboard_admin.php
Patient Dashboard:  http://localhost/Hospital/dashboard_patient.php
```

---

## ✨ WHAT'S READY AFTER SETUP

✅ Hospital Management System
✅ Admin Dashboard
✅ Patient Dashboard  
✅ Doctor Dashboard
✅ Ambulance Service (NEW)
✅ Appointments
✅ Prescriptions
✅ Medicine Orders
✅ Lab Reports
✅ Notifications
✅ Sample Data

---

## 🎓 SAMPLE CREDENTIALS

### Admin
```
Email: admin@hospital.com
Password: admin123
```

### Sample Patients (Create via Register)
```
Any email that doesn't exist
Password: (your choice, min 6 chars)
Date of birth: Any date
Contact: Any 10-digit number
```

### Sample Doctors (Wait for Admin Approval)
```
Register → Wait for admin to approve
Visit doctor registration page
Admin must verify before they can work
```

---

## 📝 FILE LOCATIONS

```
Project Root:       C:\xampp\htdocs\Hospital\

Setup Files:
  setup_database.php
  test_database_connection.php
  execute_database_setup.php
  database.sql

Dashboard Files:
  dashboard_admin.php
  dashboard_patient.php
  dashboard_doctor.php

API Files:
  api/ambulances.php
  api/ambulance_management.php
  api/appointments.php
  [other APIs...]

Config Files:
  includes/config.php
  includes/auth_helpers.php
  includes/db.php

Asset Files:
  assets/css/style.css
  assets/js/common.js
```

---

## 🎯 SUCCESS INDICATORS

Setup is complete when you see:

1. ✅ "✓ PHP: [version]" in setup page
2. ✅ "✓ MySQL: Connected" in setup page
3. ✅ "✓ Database: Exists" or green success after creation
4. ✅ Can login with admin@hospital.com
5. ✅ Can see all dashboards
6. ✅ Can request ambulance as patient
7. ✅ Can assign ambulances as admin

---

## 🚀 YOU'RE READY!

After following these steps:
- Database is fully configured
- All tables created with indexes
- Sample data loaded
- Ambulance service ready
- Ready for testing/development

**Time Needed:** 5 minutes
**Difficulty:** Easy
**Risk:** None (fresh setup)

Let's go! 🚑✨

---

### Next: Visit setup_database.php to start!
```
http://localhost/Hospital/setup_database.php
```
