
<?php
session_start();
require 'db.php';

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'doctor'
) {
    http_response_code(401);
    echo json_encode(['success' => false], JSON_UNESCAPED_UNICODE);
    exit;
}

$teacherId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT name FROM teachers WHERE id = ? LIMIT 1"
);

$stmt->bind_param('i', $teacherId);
$stmt->execute();

$row = $stmt->get_result()->fetch_assoc();

echo json_encode([
    'name' => $row['name'] ?? ''
], JSON_UNESCAPED_UNICODE);

$stmt->close();
?>
