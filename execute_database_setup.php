<?php
// Execute Database Setup
header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => '',
    'tables_created' => 0,
    'errors' => []
];

try {
    // Connection parameters
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db_name = 'hospital_management';

    // Connect to MySQL
    $mysqli = new mysqli($host, $user, $pass);

    if ($mysqli->connect_error) {
        $response['message'] = 'Connection error: ' . $mysqli->connect_error;
        http_response_code(400);
        echo json_encode($response);
        exit;
    }

    // Set charset
    $mysqli->set_charset('utf8mb4');

    // Drop existing database if it exists
    $mysqli->query("DROP DATABASE IF EXISTS `$db_name`");
    if ($mysqli->error) {
        $response['errors'][] = 'Drop database error: ' . $mysqli->error;
    }

    // Create new database
    $sql = "CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$mysqli->query($sql)) {
        $response['message'] = 'Failed to create database: ' . $mysqli->error;
        http_response_code(400);
        echo json_encode($response);
        exit;
    }

    // Select the database
    $mysqli->select_db($db_name);

    // Read database.sql file
    $sql_file = __DIR__ . '/database.sql';
    if (!file_exists($sql_file)) {
        $response['message'] = 'database.sql file not found at: ' . $sql_file;
        http_response_code(400);
        echo json_encode($response);
        exit;
    }

    $sql_content = file_get_contents($sql_file);

    // Remove comments and split by semicolon
    $sql_content = preg_replace('/--.*$/m', '', $sql_content); // Remove -- comments
    $sql_content = preg_replace('/\/\*.*?\*\//s', '', $sql_content); // Remove /* */ comments
    $sql_statements = array_filter(
        array_map('trim', explode(';', $sql_content)),
        function($stmt) { return !empty($stmt); }
    );

    // Execute each statement
    $tables_created = 0;
    foreach ($sql_statements as $statement) {
        if (trim($statement)) {
            if (!$mysqli->query($statement)) {
                $response['errors'][] = $mysqli->error;
            } else {
                // Count CREATE TABLE statements
                if (stripos($statement, 'CREATE TABLE') !== false) {
                    $tables_created++;
                }
            }
        }
    }

    if (count($response['errors']) === 0) {
        $response['success'] = true;
        $response['message'] = 'Database setup completed successfully';
        $response['tables_created'] = $tables_created;
    } else {
        $response['message'] = 'Setup completed with some errors (tables may have been created)';
        $response['success'] = true; // Partial success
        $response['tables_created'] = $tables_created;
    }

    $mysqli->close();

} catch (Exception $e) {
    $response['message'] = 'Exception: ' . $e->getMessage();
    $response['errors'][] = $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
