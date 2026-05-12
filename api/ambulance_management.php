<?php
// Ambulance Management Tool - Easy way to add/manage ambulances and drivers

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';

init_session();

// Only allow admin or if no admin session exists (setup mode)
if (isset($_SESSION['user_id']) && $_SESSION['role'] !== 'admin') {
    api_response(false, 'Unauthorized - Admin access required');
}

$pdo = getDbConnection();
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($action) {
        case 'list_ambulances':
            list_ambulances();
            break;
        case 'list_drivers':
            list_drivers();
            break;
        case 'add_ambulance':
            add_ambulance();
            break;
        case 'add_driver':
            add_driver();
            break;
        case 'delete_ambulance':
            delete_ambulance();
            break;
        case 'delete_driver':
            delete_driver();
            break;
        case 'update_driver_ambulance':
            update_driver_ambulance();
            break;
        default:
                api_response(false, 'Invalid action');
    }
} catch (Exception $e) {
        api_response(false, 'Error: ' . $e->getMessage());
}

function list_ambulances() {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            a.*,
            COUNT(d.id) as drivers_count
        FROM ambulance a
        LEFT JOIN ambulance_driver d ON a.id = d.ambulance_id
        GROUP BY a.id
        ORDER BY a.ambulance_number
    ");
    $stmt->execute();
    api_response(true, 'Ambulances retrieved', $stmt->fetchAll());
}

function list_drivers() {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            d.*,
            a.ambulance_number,
            a.registration_number
        FROM ambulance_driver d
        LEFT JOIN ambulance a ON d.ambulance_id = a.id
        ORDER BY d.name
    ");
    $stmt->execute();
    api_response(true, 'Drivers retrieved', $stmt->fetchAll());
}

function add_ambulance() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['ambulance_number', 'registration_number'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            api_response(false, "Field '$field' is required");
        }
    }
    
    $ambulance_number = sanitize_input($data['ambulance_number']);
    $registration_number = sanitize_input($data['registration_number']);
    $equipment = sanitize_input($data['equipment'] ?? '');
    $notes = sanitize_input($data['notes'] ?? '');
    $capacity = (int)($data['capacity'] ?? 2);
    
    $stmt = $pdo->prepare("
        INSERT INTO ambulance (ambulance_number, registration_number, equipment, capacity, status)
        VALUES (?, ?, ?, ?, 'Available')
    ");
    $stmt->execute([$ambulance_number, $registration_number, $equipment, $capacity]);
    
    api_response(true, 'Ambulance added successfully', ['id' => $pdo->lastInsertId()]);
}

function add_driver() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    
    $required = ['name', 'phone', 'license_number'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            api_response(false, "Field '$field' is required");
        }
    }
    
    $name = sanitize_input($data['name']);
    $phone = sanitize_input($data['phone']);
    $license_number = sanitize_input($data['license_number']);
    $ambulance_id = !empty($data['ambulance_id']) ? (int)$data['ambulance_id'] : null;
    
    $stmt = $pdo->prepare("
        INSERT INTO ambulance_driver (name, phone, license_number, ambulance_id, is_available)
        VALUES (?, ?, ?, ?, 1)
    ");
    $stmt->execute([$name, $phone, $license_number, $ambulance_id]);
    
    api_response(true, 'Driver added successfully', ['id' => $pdo->lastInsertId()]);
}

function delete_ambulance() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['id'])) {
        api_response(false, 'Ambulance ID is required');
    }
    
    $id = (int)$data['id'];
    
    $stmt = $pdo->prepare("DELETE FROM ambulance WHERE id = ?");
    $stmt->execute([$id]);
    
    api_response(true, 'Ambulance deleted successfully');
}

function delete_driver() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['id'])) {
        api_response(false, 'Driver ID is required');
    }
    
    $id = (int)$data['id'];
    
    $stmt = $pdo->prepare("DELETE FROM ambulance_driver WHERE id = ?");
    $stmt->execute([$id]);
    
    api_response(true, 'Driver deleted successfully');
}

function update_driver_ambulance() {
    global $pdo;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['driver_id'])) {
        api_response(false, 'Driver ID is required');
    }
    
    $driver_id = (int)$data['driver_id'];
    $ambulance_id = !empty($data['ambulance_id']) ? (int)$data['ambulance_id'] : null;
    
    $stmt = $pdo->prepare("UPDATE ambulance_driver SET ambulance_id = ? WHERE id = ?");
    $stmt->execute([$ambulance_id, $driver_id]);
    
    api_response(true, 'Driver ambulance assignment updated');
}

function api_response($success, $message, $data = null) {
    http_response_code($success ? 200 : 400);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}
?>
