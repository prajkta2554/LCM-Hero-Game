<?php
// save_score.php
header('Content-Type: text/plain; charset=utf-8');

// adjust DB credentials if needed
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'lcm_game';

$name = isset($_POST['name']) ? trim($_POST['name']) : 'Anonymous';
$score = isset($_POST['score']) ? intval($_POST['score']) : 0;

if (!$name) $name = 'Anonymous';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo "DB connection error.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO scores (name, score, created_at) VALUES (?, ?, NOW())");
$stmt->bind_param("si", $name, $score);
if ($stmt->execute()) {
    echo "Saved score for {$name} ({$score})";
} else {
    http_response_code(500);
    echo "Could not save score.";
}
$stmt->close();
$conn->close();
?>
