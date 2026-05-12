<?php
// Test Database Connection
header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => '',
    'database_exists' => false,
    'table_count' => 0
];

try {
    // Connection parameters
    $host = 'localhost';
    $user = 'root';
    $pass = '';

    // Try to connect
    $mysqli = new mysqli($host, $user, $pass);

    if ($mysqli->connect_error) {
        $response['message'] = 'Connection error: ' . $mysqli->connect_error;
        http_response_code(400);
    } else {
        $response['success'] = true;
        $response['message'] = 'Successfully connected to MySQL';

        // Check if database exists
        $result = $mysqli->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = 'hospital_management'");
        
        if ($result && $result->num_rows > 0) {
            $response['database_exists'] = true;
            
            // Count tables
            $table_result = $mysqli->query("SELECT COUNT(*) as count FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'hospital_management'");
            if ($table_result) {
                $row = $table_result->fetch_assoc();
                $response['table_count'] = $row['count'];
            }
        }

        $mysqli->close();
    }
} catch (Exception $e) {
    $response['message'] = 'Exception: ' . $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
