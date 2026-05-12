# 🚑 AMBULANCE SERVICE WORKFLOW DIAGRAMS

## Patient Request Workflow

```
PATIENT WORKFLOW
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. LOGIN
   └─ Email: patient@email.com
   └─ Password: ****
   └─ → Dashboard

2. REQUEST AMBULANCE
   ├─ Select Priority
   │  ├─ 🟢 Normal
   │  ├─ 🟠 Urgent
   │  └─ 🔴 Emergency
   ├─ Enter Pickup Location
   ├─ Enter Destination
   ├─ Enter Reason
   └─ Click "Submit Request"

3. NOTIFICATION
   └─ ✓ "Request submitted successfully"
   
4. WAIT FOR ASSIGNMENT
   ├─ Status: Requested
   ├─ Can see in "My Ambulance Requests"
   ├─ Can cancel if not assigned yet
   └─ Admin gets notification

5. AMBULANCE ASSIGNED
   ├─ Status: Assigned
   ├─ See ambulance number
   ├─ See driver name
   └─ Get notification

6. AMBULANCE DISPATCHED
   ├─ Status: Dispatched
   ├─ Driver on the way
   └─ Get notification

7. AMBULANCE IN TRANSIT
   ├─ Status: In_Transit
   ├─ Estimated arrival showing
   └─ Get notification

8. ARRIVED AT PICKUP
   ├─ Status: Arrived
   ├─ Ambulance here
   └─ Get notification

9. COMPLETE
   ├─ Status: Completed
   ├─ Request finished
   └─ Can make another request

ALTERNATIVE: CANCEL REQUEST
   └─ Can cancel only if status is "Requested"
   └─ Once assigned, cannot cancel
```

---

## Admin Request Management Workflow

```
ADMIN WORKFLOW
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

MANAGE REQUESTS
━━━━━━━━━━━━━━━━

1. VIEW ALL REQUESTS
   ├─ Login: admin@hospital.com / admin123
   ├─ Go to Dashboard
   ├─ Click "🚑 Ambulance" tab
   └─ See "Active Ambulance Requests"

2. SORT BY PRIORITY
   └─ Shows: 🔴 Emergency → 🟠 Urgent → 🟢 Normal

3. ASSIGN AMBULANCE
   ├─ For "Requested" status only
   ├─ Click "Assign" button
   ├─ Modal opens
   ├─ Select Ambulance (Available ones only)
   ├─ Select Driver (Available ones only)
   ├─ Click "Assign & Dispatch"
   └─ Status → "Assigned"

4. UPDATE STATUS
   ├─ See dropdown in request row
   ├─ Change status:
   │  ├─ Requested → Assigned
   │  ├─ Assigned → Dispatched
   │  ├─ Dispatched → In_Transit
   │  ├─ In_Transit → Arrived
   │  ├─ Arrived → Completed
   │  └─ Any → Cancelled (emergency)
   └─ Status updates automatically

MANAGE FLEET
━━━━━━━━━━━━━━━━

1. ADD AMBULANCE
   ├─ Click "Add Ambulance" button
   ├─ Modal opens
   ├─ Enter:
   │  ├─ Ambulance Number (e.g., AMB-001)
   │  ├─ Registration Number (e.g., DH-01-AB-0001)
   │  ├─ Equipment (e.g., "Oxygen, Stretcher, Monitor")
   │  ├─ Capacity (e.g., 2 or 4)
   │  └─ Notes (optional)
   ├─ Click "Add"
   └─ → "Ambulance created successfully"

2. VIEW FLEET
   ├─ Table shows:
   │  ├─ Ambulance Number
   │  ├─ Registration
   │  ├─ Status (Available/Busy/Maintenance)
   │  ├─ Capacity
   │  ├─ Drivers (count)
   │  └─ Delete button
   └─ Status updates automatically

3. DELETE AMBULANCE
   ├─ Click "Delete" button
   ├─ Confirmation dialog
   ├─ Click "Yes"
   └─ → Removed from fleet

MANAGE DRIVERS
━━━━━━━━━━━━━━━━

1. ADD DRIVER
   ├─ Click "Add Driver" button
   ├─ Modal opens
   ├─ Enter:
   │  ├─ Name (e.g., "Ahmed Khan")
   │  ├─ Phone (e.g., "01712345678")
   │  ├─ License Number (e.g., "DL0012345")
   │  └─ Assign to Ambulance (optional)
   ├─ Click "Add"
   └─ → "Driver created successfully"

2. VIEW DRIVERS
   ├─ Table shows:
   │  ├─ Name
   │  ├─ Phone
   │  ├─ License
   │  ├─ Assigned Ambulance
   │  ├─ Availability (Available/Busy)
   │  └─ Delete button
   └─ Availability updates automatically

3. DELETE DRIVER
   ├─ Click "Delete" button
   ├─ Confirmation dialog
   ├─ Click "Yes"
   └─ → Removed from system
```

---

## System Architecture

```
┌─────────────────────────────────────────────────────────┐
│                   HOSPITAL SYSTEM                        │
└─────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────┐
│                      FRONTEND                            │
├─────────────────────────────────────────────────────────┤
│                                                           │
│  Patient Dashboard          Admin Dashboard             │
│  ├─ Request Form            ├─ Active Requests          │
│  ├─ My Requests             ├─ Fleet Management         │
│  ├─ Status Tracking         ├─ Driver Management        │
│  └─ Cancel Option           └─ Status Updates           │
│                                                           │
└──────────────────────────────────────────────────────────┘
                        ↓ API Calls ↓
┌──────────────────────────────────────────────────────────┐
│                      BACKEND APIs                         │
├──────────────────────────────────────────────────────────┤
│                                                            │
│  api/ambulances.php                                       │
│  ├─ POST /ambulances → Create request                    │
│  ├─ GET /ambulances → List requests                      │
│  ├─ PUT /ambulances?action=assign → Assign               │
│  ├─ PUT /ambulances?action=status → Update status        │
│  └─ PUT /ambulances?action=cancel → Cancel               │
│                                                            │
│  api/ambulance_management.php                             │
│  ├─ POST → Add ambulance/driver                          │
│  ├─ GET → List ambulances/drivers                        │
│  └─ DELETE → Remove ambulance/driver                     │
│                                                            │
└──────────────────────────────────────────────────────────┘
                        ↓ Database Queries ↓
┌──────────────────────────────────────────────────────────┐
│                      DATABASE                             │
├──────────────────────────────────────────────────────────┤
│                                                            │
│  ambulance_request                                        │
│  ├─ id, patient_id, ambulance_id, driver_id              │
│  ├─ pickup_location, destination_location                │
│  ├─ status (7 states), priority (3 levels)               │
│  ├─ timestamps, notes                                     │
│  └─ Indexes: patient, status, ambulance, created         │
│                                                            │
│  ambulance                                                │
│  ├─ id, ambulance_number, registration_number            │
│  ├─ status (Available/Busy/Maintenance)                  │
│  ├─ equipment, capacity                                   │
│  └─ Index: ambulance_number, status                      │
│                                                            │
│  ambulance_driver                                         │
│  ├─ id, name, phone, license_number                      │
│  ├─ ambulance_id (FK), is_available                      │
│  └─ Index: license_number, ambulance_id                  │
│                                                            │
└──────────────────────────────────────────────────────────┘
```

---

## Request Status Flow

```
STATUS TRANSITIONS
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Start
  ↓
[Requested] ← Patient clicks "Request"
  ↓ (Admin assigns ambulance)
[Assigned] ← Ambulance & driver chosen
  ↓ (Admin starts dispatch)
[Dispatched] ← Ambulance leaves station
  ↓ (Ambulance picks up patient)
[In_Transit] ← Heading to destination
  ↓ (Arrival at destination)
[Arrived] ← At location
  ↓ (Request complete)
[Completed] ← Request finished
  ↓
End

ALTERNATIVE: Cancellation
Any status except Completed/Cancelled → [Cancelled]

COLOR CODING
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🟡 Requested    #f59e0b (Amber)
🔵 Assigned     #3b82f6 (Blue)
🟣 Dispatched   #8b5cf6 (Purple)
🩵 In_Transit   #06b6d4 (Cyan)
🟢 Arrived      #10b981 (Green)
⚫ Completed    #6b7280 (Gray)
🔴 Cancelled    #ef4444 (Red)
```

---

## Priority Levels

```
PRIORITY SYSTEM
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

🟢 NORMAL
   - Regular cases
   - Non-emergency transport
   - Routine transfers
   - Response time: 30-45 minutes

🟠 URGENT
   - Serious conditions
   - Time-sensitive cases
   - May become emergency
   - Response time: 10-15 minutes

🔴 EMERGENCY
   - Life-threatening
   - Critical condition
   - Requires immediate response
   - Response time: 2-5 minutes
   - Highest priority

SORTING
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
Admin sees requests sorted by priority:
1. All 🔴 Emergency (topmost)
2. All 🟠 Urgent
3. All 🟢 Normal (bottommost)
```

---

## Availability Tracking

```
AMBULANCE AVAILABILITY
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✓ Available
  └─ Not assigned to any request
  └─ Can be assigned to new request
  └─ Shows in "Select Ambulance" dropdown

🔲 Busy
  └─ Currently assigned to active request
  └─ Cannot be assigned to new request
  └─ Automatically set when assigned
  └─ Automatically cleared when completed

🔧 Maintenance
  └─ Out of service
  └─ Cannot be assigned
  └─ Must be manually reset to "Available"

DRIVER AVAILABILITY
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✓ Available (is_available = 1)
  └─ Not currently assigned
  └─ Can be assigned to request
  └─ Shows in "Select Driver" dropdown

🔲 Busy (is_available = 0)
  └─ Currently on a trip
  └─ Cannot be assigned
  └─ Automatically set when assigned
  └─ Automatically cleared when completed

AUTO-UPDATE
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✓ Assigned
  └─ Ambulance status → "Busy"
  └─ Driver is_available → 0 (false)

✓ Completed
  └─ Ambulance status → "Available"
  └─ Driver is_available → 1 (true)

✓ Cancelled
  └─ Ambulance status → "Available"
  └─ Driver is_available → 1 (true)
```

---

## Database Relationships

```
FOREIGN KEY RELATIONSHIPS
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

user
  ├─ 1 ---→ N ambulance_request (patient_id)
  └─ 1 ---→ N ambulance_driver (created_by)

ambulance_request
  ├─ N ---→ 1 user (patient_id) [CASCADE DELETE]
  ├─ N ---→ 1 ambulance (ambulance_id) [SET NULL]
  └─ N ---→ 1 ambulance_driver (driver_id) [SET NULL]

ambulance
  └─ 1 ---→ N ambulance_driver (ambulance_id) [SET NULL]

ambulance_driver
  └─ N ---→ 1 ambulance (ambulance_id) [SET NULL]

INDEXES
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
ambulance_request:
  ├─ idx_patient (patient_id)
  ├─ idx_status (status)
  ├─ idx_ambulance (ambulance_id)
  ├─ idx_driver (driver_id)
  └─ idx_created (created_at)

ambulance:
  ├─ UNIQUE (ambulance_number)
  └─ UNIQUE (registration_number)

ambulance_driver:
  ├─ UNIQUE (license_number)
  └─ idx_ambulance (ambulance_id)
```

---

## Error Handling

```
COMMON ERRORS & RESOLUTION
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Patient Not Found
  └─ Error: "Patient not found"
  └─ Cause: Patient account deleted or invalid ID
  └─ Solution: Create new patient account

No Ambulances Available
  └─ Error: "No ambulances available"
  └─ Cause: All ambulances assigned or in maintenance
  └─ Solution: Wait or add new ambulance

No Drivers Available
  └─ Error: "No drivers available"
  └─ Cause: All drivers busy
  └─ Solution: Wait or add new driver

Invalid Status Transition
  └─ Error: "Cannot update from X to Y"
  └─ Cause: Trying invalid status progression
  └─ Solution: Follow status workflow

Cannot Cancel
  └─ Error: "Cannot cancel completed request"
  └─ Cause: Request already completed
  └─ Solution: Make new request

Invalid Coordinates
  └─ Error: "Invalid location format"
  └─ Cause: Location field empty or invalid
  └─ Solution: Enter valid address
```

---

## Performance Tips

```
OPTIMIZATION CHECKLIST
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

✓ Database
  └─ All indexes created
  └─ Foreign keys configured
  └─ Queries optimized

✓ API Calls
  └─ Minimal data transfer
  └─ JSON responses
  └─ Caching possible

✓ Frontend
  └─ Minimal DOM manipulation
  └─ Event delegation
  └─ CSS optimized

✓ Scaling
  └─ Stateless API
  └─ Can run multiple instances
  └─ Database can be replicated
```

---

## Testing Workflow

```
COMPLETE TEST PATH
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

1. SETUP (5 min)
   ├─ Run setup_database.php
   ├─ Run ambulance_setup.php
   └─ Verify sample data

2. PATIENT TEST (10 min)
   ├─ Register new patient
   ├─ Login as patient
   ├─ Go to Ambulance tab
   ├─ Fill request form
   ├─ Submit request
   └─ See it in list

3. ADMIN TEST (15 min)
   ├─ Login as admin
   ├─ Go to Ambulance tab
   ├─ See patient request
   ├─ Click Assign
   ├─ Select ambulance & driver
   ├─ Click Assign & Dispatch
   └─ See status update

4. STATUS TEST (10 min)
   ├─ Watch status changes
   ├─ Try updating manually
   ├─ Check for notifications
   ├─ See ambulance go Busy
   └─ See driver become unavailable

5. COMPLETION TEST (10 min)
   ├─ Mark as Completed
   ├─ See ambulance Available again
   ├─ See driver available again
   └─ Request in completed list

TOTAL: ~50 minutes comprehensive test
```

---

**Created:** May 4, 2026
**Version:** 1.0 Complete
**Status:** ✅ Ready to Use
