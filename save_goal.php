<?php
header('Content-Type: application/json');

// Database credentials
$host = 'localhost';
$dbname = 'edu_log'; // ✅ change this
$username = 'root';             // default for XAMPP
$password = '';                 // default for XAMPP

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $e->getMessage()]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['goal-title'] ?? '';
    $description = $_POST['goal-description'] ?? '';
    $target_hours = $_POST['goal-target-hours'] ?? 0;
    $deadline = $_POST['goal-deadline'] ?? null;
    $subject = $_POST['goal-subject'] ?? '';

    if (!empty($title) && $target_hours > 0) {
        $stmt = $conn->prepare("INSERT INTO goals (title, description, target_hours, deadline, subject)
                                VALUES (?, ?, ?, ?, ?)");
        $success = $stmt->execute([$title, $description, $target_hours, $deadline, $subject]);

        if ($success) {
            $id = $conn->lastInsertId();
            echo json_encode(["success" => true, "message" => "Goal saved", "id" => $id]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to save goal"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Title and target hours required"]);
    }
}
?>
