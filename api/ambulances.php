<?php
// Ambulance Service API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Route based on HTTP method and action
if ($method === 'POST' && empty($action)) {
    request_ambulance();
} elseif ($method === 'GET' && $action === 'available') {
    get_available_ambulances();
} elseif ($method === 'GET' && $action === 'drivers') {
    get_available_drivers();
} elseif ($method === 'GET') {
    get_ambulance_requests();
} elseif ($method === 'PUT' && $action === 'assign') {
    assign_ambulance();
} elseif ($method === 'PUT' && $action === 'status') {
    update_request_status();
} elseif ($method === 'PUT' && $action === 'cancel') {
    cancel_request();
} else {
    json_response(false, 'Invalid request');
}

// Request ambulance
function request_ambulance() {
    global $pdo;
    require_any_role(['patient']);
    
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'];
    
    // Validate required fields
    $required = ['pickup_location', 'destination_location', 'reason', 'priority'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    $pickup_location = sanitize_input($data['pickup_location']);
    $destination_location = sanitize_input($data['destination_location']);
    $reason = sanitize_input($data['reason']);
    $priority = sanitize_input($data['priority']);
    
    // Validate priority
    if (!in_array($priority, ['Normal', 'Urgent', 'Emergency'])) {
        json_response(false, 'Invalid priority level');
    }
    
    // Verify patient exists
    $stmt = $pdo->prepare("SELECT user_id FROM patient WHERE user_id = ?");
    $stmt->execute([$user_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Patient not found');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Create ambulance request
        $stmt = $pdo->prepare("
            INSERT INTO ambulance_request 
            (patient_id, pickup_location, destination_location, reason, priority, status)
            VALUES (?, ?, ?, ?, ?, 'Requested')
        ");
        $stmt->execute([$user_id, $pickup_location, $destination_location, $reason, $priority]);
        $request_id = $pdo->lastInsertId();
        
        // Create notification for admin
        $stmt = $pdo->prepare("
            INSERT INTO notification (user_id, type, message, related_type, related_id)
            SELECT id, 'ambulance_request', ?, 'ambulance_request', ?
            FROM user WHERE role = 'admin'
        ");
        $stmt->execute(["New ambulance request - Priority: $priority", $request_id]);
        
        $pdo->commit();
        json_response(true, 'Ambulance request created successfully', ['request_id' => $request_id]);
    } catch (Exception $e) {
        $pdo->rollBack();
        json_response(false, 'Error creating request: ' . $e->getMessage());
    }
}

// Get ambulance requests
function get_ambulance_requests() {
    global $pdo;
    require_auth();
    
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    
    try {
        if ($role === 'patient') {
            // Get patient's own requests
            $stmt = $pdo->prepare("
                SELECT 
                    ar.*,
                    a.ambulance_number,
                    ad.name as driver_name,
                    ad.phone as driver_phone,
                    p.name as patient_name
                FROM ambulance_request ar
                LEFT JOIN ambulance a ON ar.ambulance_id = a.id
                LEFT JOIN ambulance_driver ad ON ar.driver_id = ad.id
                LEFT JOIN patient p ON ar.patient_id = p.user_id
                WHERE ar.patient_id = ?
                ORDER BY ar.created_at DESC
            ");
            $stmt->execute([$user_id]);
        } elseif ($role === 'admin') {
            // Get all requests
            $stmt = $pdo->prepare("
                SELECT 
                    ar.*,
                    a.ambulance_number,
                    ad.name as driver_name,
                    ad.phone as driver_phone,
                    p.name as patient_name,
                    pa.contact as patient_contact
                FROM ambulance_request ar
                LEFT JOIN ambulance a ON ar.ambulance_id = a.id
                LEFT JOIN ambulance_driver ad ON ar.driver_id = ad.id
                LEFT JOIN patient p ON ar.patient_id = p.user_id
                LEFT JOIN patient pa ON ar.patient_id = pa.user_id
                ORDER BY 
                    CASE ar.priority 
                        WHEN 'Emergency' THEN 1
                        WHEN 'Urgent' THEN 2
                        WHEN 'Normal' THEN 3
                    END,
                    ar.created_at DESC
            ");
            $stmt->execute();
        } else {
            json_response(false, 'Unauthorized');
        }
        
        $requests = $stmt->fetchAll();
        json_response(true, 'Requests retrieved successfully', $requests);
    } catch (Exception $e) {
        json_response(false, 'Error retrieving requests: ' . $e->getMessage());
    }
}

// Get available ambulances
function get_available_ambulances() {
    global $pdo;
    require_any_role(['admin']);
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                a.*,
                COUNT(ad.id) as drivers_count
            FROM ambulance a
            LEFT JOIN ambulance_driver ad ON a.id = ad.ambulance_id
            WHERE a.status = 'Available'
            GROUP BY a.id
            ORDER BY a.ambulance_number
        ");
        $stmt->execute();
        $ambulances = $stmt->fetchAll();
        json_response(true, 'Available ambulances retrieved', $ambulances);
    } catch (Exception $e) {
        json_response(false, 'Error retrieving ambulances: ' . $e->getMessage());
    }
}

// Get available drivers
function get_available_drivers() {
    global $pdo;
    require_any_role(['admin']);
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM ambulance_driver
            WHERE is_available = 1
            ORDER BY name
        ");
        $stmt->execute();
        $drivers = $stmt->fetchAll();
        json_response(true, 'Available drivers retrieved', $drivers);
    } catch (Exception $e) {
        json_response(false, 'Error retrieving drivers: ' . $e->getMessage());
    }
}

// Assign ambulance to request
function assign_ambulance() {
    global $pdo;
    require_any_role(['admin']);
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (empty($data['request_id']) || empty($data['ambulance_id']) || empty($data['driver_id'])) {
        json_response(false, 'Missing required fields');
    }
    
    $request_id = (int)$data['request_id'];
    $ambulance_id = (int)$data['ambulance_id'];
    $driver_id = (int)$data['driver_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Verify request exists
        $stmt = $pdo->prepare("SELECT * FROM ambulance_request WHERE id = ?");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch();
        if (!$request) {
            $pdo->rollBack();
            json_response(false, 'Request not found');
        }
        
        // Verify ambulance exists and is available
        $stmt = $pdo->prepare("SELECT * FROM ambulance WHERE id = ? AND status = 'Available'");
        $stmt->execute([$ambulance_id]);
        if (!$stmt->fetch()) {
            $pdo->rollBack();
            json_response(false, 'Ambulance not available');
        }
        
        // Verify driver exists and is available
        $stmt = $pdo->prepare("SELECT * FROM ambulance_driver WHERE id = ? AND is_available = 1");
        $stmt->execute([$driver_id]);
        if (!$stmt->fetch()) {
            $pdo->rollBack();
            json_response(false, 'Driver not available');
        }
        
        // Update request with ambulance and driver
        $stmt = $pdo->prepare("
            UPDATE ambulance_request
            SET ambulance_id = ?, driver_id = ?, status = 'Assigned', estimated_arrival_time = DATE_ADD(NOW(), INTERVAL 10 MINUTE)
            WHERE id = ?
        ");
        $stmt->execute([$ambulance_id, $driver_id, $request_id]);
        
        // Update ambulance status
        $stmt = $pdo->prepare("UPDATE ambulance SET status = 'Busy' WHERE id = ?");
        $stmt->execute([$ambulance_id]);
        
        // Update driver availability
        $stmt = $pdo->prepare("UPDATE ambulance_driver SET is_available = 0 WHERE id = ?");
        $stmt->execute([$driver_id]);
        
        // Create notification for patient
        $stmt = $pdo->prepare("
            INSERT INTO notification (user_id, type, message, related_type, related_id)
            VALUES (?, 'ambulance_assigned', 'Ambulance assigned to your request', 'ambulance_request', ?)
        ");
        $stmt->execute([$request['patient_id'], $request_id]);
        
        $pdo->commit();
        json_response(true, 'Ambulance assigned successfully');
    } catch (Exception $e) {
        $pdo->rollBack();
        json_response(false, 'Error assigning ambulance: ' . $e->getMessage());
    }
}

// Update request status
function update_request_status() {
    global $pdo;
    require_any_role(['admin']);
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['request_id']) || empty($data['status'])) {
        json_response(false, 'Missing required fields');
    }
    
    $request_id = (int)$data['request_id'];
    $status = sanitize_input($data['status']);
    
    $valid_statuses = ['Requested', 'Assigned', 'Dispatched', 'In_Transit', 'Arrived', 'Completed', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        json_response(false, 'Invalid status');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Get current request
        $stmt = $pdo->prepare("SELECT * FROM ambulance_request WHERE id = ?");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch();
        
        if (!$request) {
            $pdo->rollBack();
            json_response(false, 'Request not found');
        }
        
        // Update status
        if ($status === 'Completed' || $status === 'Cancelled') {
            // Free up ambulance and driver
            if ($request['ambulance_id']) {
                $stmt = $pdo->prepare("UPDATE ambulance SET status = 'Available' WHERE id = ?");
                $stmt->execute([$request['ambulance_id']]);
            }
            if ($request['driver_id']) {
                $stmt = $pdo->prepare("UPDATE ambulance_driver SET is_available = 1 WHERE id = ?");
                $stmt->execute([$request['driver_id']]);
            }
            
            $completion_time = ($status === 'Completed') ? date('Y-m-d H:i:s') : null;
            $stmt = $pdo->prepare("
                UPDATE ambulance_request
                SET status = ?, completion_time = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$status, $completion_time, $request_id]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE ambulance_request
                SET status = ?, updated_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$status, $request_id]);
        }
        
        // Notify patient of status change
        $stmt = $pdo->prepare("
            INSERT INTO notification (user_id, type, message, related_type, related_id)
            VALUES (?, 'ambulance_status_update', ?, 'ambulance_request', ?)
        ");
        $stmt->execute([$request['patient_id'], "Ambulance status updated to: $status", $request_id]);
        
        $pdo->commit();
        json_response(true, 'Status updated successfully');
    } catch (Exception $e) {
        $pdo->rollBack();
        json_response(false, 'Error updating status: ' . $e->getMessage());
    }
}

// Cancel ambulance request
function cancel_request() {
    global $pdo;
    require_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['request_id'])) {
        json_response(false, 'Request ID is required');
    }
    
    $request_id = (int)$data['request_id'];
    $user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];
    
    try {
        $pdo->beginTransaction();
        
        // Get request
        $stmt = $pdo->prepare("SELECT * FROM ambulance_request WHERE id = ?");
        $stmt->execute([$request_id]);
        $request = $stmt->fetch();
        
        if (!$request) {
            $pdo->rollBack();
            json_response(false, 'Request not found');
        }
        
        // Check authorization (patient or admin)
        if ($role === 'patient' && $request['patient_id'] != $user_id) {
            $pdo->rollBack();
            json_response(false, 'Unauthorized');
        }
        
        // Only cancel if not already completed or cancelled
        if (in_array($request['status'], ['Completed', 'Cancelled'])) {
            $pdo->rollBack();
            json_response(false, 'Cannot cancel request with status: ' . $request['status']);
        }
        
        // Free up ambulance and driver
        if ($request['ambulance_id']) {
            $stmt = $pdo->prepare("UPDATE ambulance SET status = 'Available' WHERE id = ?");
            $stmt->execute([$request['ambulance_id']]);
        }
        if ($request['driver_id']) {
            $stmt = $pdo->prepare("UPDATE ambulance_driver SET is_available = 1 WHERE id = ?");
            $stmt->execute([$request['driver_id']]);
        }
        
        // Update status to cancelled
        $stmt = $pdo->prepare("UPDATE ambulance_request SET status = 'Cancelled', updated_at = NOW() WHERE id = ?");
        $stmt->execute([$request_id]);
        
        $pdo->commit();
        json_response(true, 'Request cancelled successfully');
    } catch (Exception $e) {
        $pdo->rollBack();
        json_response(false, 'Error cancelling request: ' . $e->getMessage());
    }
}
?>
