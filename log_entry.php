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
    'id' => null
];

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Create database if it doesn't exist
        $conn = new PDO("mysql:host=$host", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database if it doesn't exist
        $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
        $conn->exec("USE `$dbname`");
        
        // Create table if it doesn't exist
        $sql = "CREATE TABLE IF NOT EXISTS `study_log` (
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
        
        // Get form data
        $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
        $topic = isset($_POST['topic']) ? trim($_POST['topic']) : '';
        $date = isset($_POST['date']) ? $_POST['date'] : date('Y-m-d');
        $duration = isset($_POST['duration']) ? floatval($_POST['duration']) : 0;
        $category = isset($_POST['category']) ? $_POST['category'] : 'study';
        $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
        
        // Validate data
        if (empty($subject)) {
            throw new Exception("Subject is required");
        }
        
        if (empty($topic)) {
            throw new Exception("Topic is required");
        }
        
        if ($duration <= 0) {
            throw new Exception("Duration must be greater than 0");
        }
        
        // Insert data into database
        $stmt = $conn->prepare("INSERT INTO study_log (subject, topic, date, duration, category, notes) 
                               VALUES (:subject, :topic, :date, :duration, :category, :notes)");
        
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':topic', $topic);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':duration', $duration);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':notes', $notes);
        
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = "Entry saved successfully!";
            $response['id'] = $conn->lastInsertId();
        } else {
            throw new Exception("Failed to save entry");
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
    
    // Check if this is an AJAX request
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // Return JSON response
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entry Result - Edu-Log</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container" style="padding: 2rem; max-width: 800px; margin: 0 auto;">
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php if ($response['success']): ?>
                <div style="background-color: #4CAF50; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <h2>Success!</h2>
                    <p><?php echo $response['message']; ?></p>
                </div>
            <?php else: ?>
                <div style="background-color: #f44336; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <h2>Error</h2>
                    <p><?php echo $response['message']; ?></p>
                </div>
            <?php endif; ?>
            
            <a href="index.html" style="display: inline-block; background-color: #2196F3; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;">Return to Dashboard</a>
        <?php else: ?>
            <div style="background-color: #f44336; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                <h2>Error</h2>
                <p>This page should be accessed via form submission.</p>
            </div>
            
            <a href="index.html" style="display: inline-block; background-color: #2196F3; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px;">Return to Dashboard</a>
        <?php endif; ?>
    </div>
</body>
</html>