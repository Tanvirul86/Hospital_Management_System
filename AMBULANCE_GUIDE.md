# 🚑 Ambulance Service Implementation Guide

## Quick Start

### 1. **Setup Database**
```sql
-- Run database.sql first to create tables
-- This includes sample ambulances and drivers
```

### 2. **Initialize Sample Data**
Visit: `http://localhost/Hospital/ambulance_setup.php`
- Click "Add Sample Ambulances" 
- Click "Add Sample Drivers"

### 3. **Test the Feature**

#### As Patient:
1. Login as patient
2. Go to Dashboard → "🚑 Ambulance" tab
3. Click "Request Ambulance"
4. Fill form:
   - Priority: Normal/Urgent/Emergency
   - Pickup Location: "Dhaka Medical College"
   - Destination: "Lab Test Center"
   - Reason: "Urgent lab test required"
5. Submit ✅

#### As Admin:
1. Login as admin (admin@hospital.com / admin123)
2. Go to Dashboard → "🚑 Ambulance" tab
3. See "Active Ambulance Requests"
4. Click "Assign" button
5. Select Ambulance and Driver
6. Click "Assign & Dispatch"
7. Update Status: Dispatched → In Transit → Arrived → Completed

---

## 📁 File Structure

### Database Tables
```
ambulance
├── id (Primary Key)
├── ambulance_number (Unique)
├── registration_number (Unique)
├── status (Available/Busy/Maintenance)
├── equipment
├── capacity
└── created_at

ambulance_driver
├── id (Primary Key)
├── name
├── phone
├── license_number (Unique)
├── ambulance_id (Foreign Key)
├── is_available (1/0)
└── created_at

ambulance_request
├── id (Primary Key)
├── patient_id (Foreign Key)
├── ambulance_id (Foreign Key)
├── driver_id (Foreign Key)
├── pickup_location
├── destination_location
├── reason
├── status (Requested/Assigned/Dispatched/In_Transit/Arrived/Completed/Cancelled)
├── priority (Normal/Urgent/Emergency)
├── estimated_arrival_time
├── completion_time
├── created_at
└── updated_at
```

### API Endpoints

#### For Patients
```
POST   /api/ambulances.php
       Request ambulance
       Body: { pickup_location, destination_location, reason, priority }

GET    /api/ambulances.php
       Get patient's ambulance requests

PUT    /api/ambulances.php?action=cancel
       Cancel ambulance request
       Body: { request_id }
```

#### For Admin
```
GET    /api/ambulances.php
       Get all ambulance requests (sorted by priority)

GET    /api/ambulances.php?action=available
       Get available ambulances

GET    /api/ambulances.php?action=drivers
       Get available drivers

PUT    /api/ambulances.php?action=assign
       Assign ambulance to request
       Body: { request_id, ambulance_id, driver_id }

PUT    /api/ambulances.php?action=status
       Update request status
       Body: { request_id, status }
```

#### Management Tools
```
GET    /api/ambulance_management.php?action=list_ambulances
       Get all ambulances

GET    /api/ambulance_management.php?action=list_drivers
       Get all drivers

POST   /api/ambulance_management.php?action=add_ambulance
       Add new ambulance
       Body: { ambulance_number, registration_number, equipment, capacity }

POST   /api/ambulance_management.php?action=add_driver
       Add new driver
       Body: { name, phone, license_number, ambulance_id }

POST   /api/ambulance_management.php?action=delete_ambulance
       Delete ambulance
       Body: { id }

POST   /api/ambulance_management.php?action=delete_driver
       Delete driver
       Body: { id }
```

### UI Files

```
dashboard_patient.php
├── New Tab: "🚑 Ambulance"
├── Modal: "Request Ambulance"
└── Display: Ambulance requests with status

dashboard_admin.php
├── New Tab: "🚑 Ambulance"
├── Section 1: Active Ambulance Requests
├── Section 2: Fleet Management (Ambulances list)
├── Section 3: Driver Management
├── Modal 1: "Add Ambulance"
├── Modal 2: "Add Driver"
└── Modal 3: "Assign Ambulance"
```

### Helper Files
```
ambulance_setup.php
└── Quick setup tool for testing
    ├── View current status
    ├── Add sample ambulances
    ├── Add sample drivers
    └── List all ambulances/drivers
```

---

## 🎯 Status Flow

```
Patient Request
       ↓
    Requested (🟡)
       ↓
[Admin Assigns]
       ↓
    Assigned (🔵)
       ↓
[Driver Dispatched]
       ↓
    Dispatched (🟣)
       ↓
    In_Transit (🔷)
       ↓
    Arrived (🟢)
       ↓
    Completed (⚫)
```

### Can be Cancelled from:
- Requested
- Assigned
- Dispatched
- In_Transit
- Arrived

### Cannot be Changed:
- Completed
- Cancelled

---

## 🔐 Authentication

### Role-Based Access
- **Admin**: Can view all requests, assign ambulances, manage fleet
- **Patient**: Can request ambulance, cancel own requests, view status
- **Doctor**: Cannot access ambulance features

---

## 💾 Database Initialization

Sample data is included in `database.sql`:

### Sample Ambulances (3)
```
AMB-001 - DH-01-AB-0001 (Available)
AMB-002 - DH-01-AB-0002 (Available)
AMB-003 - DH-01-AB-0003 (Available)
```

### Sample Drivers (4)
```
Ahmed Khan - 01712345678
Karim Hassan - 01812345678
Fatima Ali - 01912345678
Rashed Ahmad - 01612345678
```

---

## 🧪 Testing Checklist

### Patient Side
- [ ] Login as patient
- [ ] Navigate to Ambulance tab
- [ ] Request ambulance with Normal priority
- [ ] Request ambulance with Urgent priority
- [ ] Request ambulance with Emergency priority
- [ ] View request status in list
- [ ] Cancel a request
- [ ] Receive notification when ambulance assigned

### Admin Side
- [ ] Login as admin
- [ ] View all ambulance requests
- [ ] See requests sorted by priority (Emergency first)
- [ ] Assign ambulance to request
- [ ] Update status to Dispatched
- [ ] Update status to In_Transit
- [ ] Update status to Arrived
- [ ] Complete the request
- [ ] View available ambulances
- [ ] Add new ambulance
- [ ] View drivers
- [ ] Add new driver
- [ ] Verify ambulance becomes unavailable when assigned

### Data Validation
- [ ] Cannot request without location
- [ ] Cannot request without reason
- [ ] Cannot assign without ambulance
- [ ] Cannot assign without driver
- [ ] Notifications are created correctly

---

## 📊 Database Queries

### Check Ambulances
```sql
SELECT * FROM ambulance WHERE status = 'Available';
```

### Check Drivers
```sql
SELECT * FROM ambulance_driver WHERE is_available = 1;
```

### Check Requests
```sql
SELECT * FROM ambulance_request 
ORDER BY 
  CASE priority WHEN 'Emergency' THEN 1 WHEN 'Urgent' THEN 2 ELSE 3 END,
  created_at DESC;
```

### Check Patient Requests
```sql
SELECT * FROM ambulance_request 
WHERE patient_id = [patient_id] 
ORDER BY created_at DESC;
```

---

## 🐛 Troubleshooting

### 1. **"No ambulances available"**
   - Go to `ambulance_setup.php`
   - Add sample ambulances
   - Verify status is 'Available'

### 2. **"No drivers available"**
   - Go to `ambulance_setup.php`
   - Add sample drivers
   - Verify is_available = 1

### 3. **API Returns 401**
   - Check session login
   - Verify user_id in $_SESSION
   - Check role matches required role

### 4. **Ambulance not updated to Busy**
   - Check if assignment API returned success
   - Verify ambulance_id and driver_id are set
   - Check database directly

### 5. **Notifications not appearing**
   - Check notification table for new records
   - Verify user_id is correct
   - Reload page/check notification API

---

## 🚀 Future Enhancements

- [ ] Location tracking with Google Maps
- [ ] ETA calculation
- [ ] SMS notifications to driver
- [ ] Ambulance service pricing
- [ ] Payment integration
- [ ] Driver rating system
- [ ] Multiple ambulance types (Basic, Advanced, ICU)
- [ ] Real-time location updates
- [ ] Ambulance utilization reports
- [ ] Revenue tracking

---

## 📝 Notes

- All dates stored in UTC
- Sample ambulances and drivers can be deleted via admin panel
- Each request can only have one assigned ambulance and driver
- Ambulance becomes available again after request is completed or cancelled
- Notifications persist in database indefinitely (can be cleaned up manually)

---

**Setup Time**: ~5 minutes
**Ready to Test**: Yes! ✅
