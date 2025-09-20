<?php
// Database configuration
$host = 'localhost';
$dbname = 'edu_log';
$username = 'root'; // Change to your MySQL username
$password = ''; // Change to your MySQL password

// Initialize response
$response = [
    'success' => false,
    'message' => '',
    'entries' => []
];

try {
    // Connect to database
    $conn = new PDO("mysql:host=$host", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$dbname'");
    $dbExists = $stmt->fetchColumn();
    
    if (!$dbExists) {
        // Create database
        $conn->exec("CREATE DATABASE `$dbname`");
    }
    
    // Use database
    $conn->exec("USE `$dbname`");
    
    // Check if table exists
    $stmt = $conn->query("SHOW TABLES LIKE 'study_log'");
    $tableExists = $stmt->fetchColumn();
    
    if (!$tableExists) {
        // Create table
        $sql = "CREATE TABLE `study_log` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `subject` varchar(100) NOT NULL,
            `topic` varchar(100) NOT NULL,
            `date` date NOT NULL,
            `duration` decimal(5,2) NOT NULL,
            `category` varchar(50) NOT NULL,
            `notes` text,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $conn->exec($sql);
    }
    
    // Build query with optional filters
    $sql = "SELECT * FROM study_log WHERE 1=1";
    $params = [];
    
    // Filter by subject
    if (!empty($_GET['subject'])) {
        $sql .= " AND subject = :subject";
        $params[':subject'] = $_GET['subject'];
    }
    
    // Filter by category
    if (!empty($_GET['category'])) {
        $sql .= " AND category = :category";
        $params[':category'] = $_GET['category'];
    }
    
    // Filter by date range
    if (!empty($_GET['start_date'])) {
        $sql .= " AND date >= :start_date";
        $params[':start_date'] = $_GET['start_date'];
    }
    
    if (!empty($_GET['end_date'])) {
        $sql .= " AND date <= :end_date";
        $params[':end_date'] = $_GET['end_date'];
    }
    
    // Order by date (newest first)
    $sql .= " ORDER BY date DESC, id DESC";
    
    // Prepare and execute the statement
    $stmt = $conn->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    
    // Fetch all entries
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $response['success'] = true;
    $response['entries'] = $entries;
    
} catch (PDOException $e) {
    $response['message'] = "Database error: " . $e->getMessage();
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);