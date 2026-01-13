<?php
session_start();
include 'config.php'; // Your database connection file

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['score']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $score = $data['score'];

    // Update Streak logic here (Example: +1 streak day)
    $sql = "UPDATE users SET streak = streak + 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    
    $_SESSION['streak'] = ($_SESSION['streak'] ?? 0) + 1;
    
    echo "Saved Successfully";
}
?>