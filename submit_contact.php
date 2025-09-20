<?php
header('Content-Type: application/json');

// Database connection
$host = 'localhost';
$dbname = 'edu_log'; // ✅ Change to your DB name
$username = 'root';             // default for XAMPP
$password = '';                 // default for XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "DB connection failed: " . $e->getMessage()]);
    exit;
}

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            echo json_encode(["success" => true, "message" => "Message submitted successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to save message."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
    }
}
?>
