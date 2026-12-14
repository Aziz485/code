
<?php
session_start();
require 'db.php';

header('Content-Type: application/json; charset=utf-8');

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'student'
) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}

$studentId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT
        id,
        title,
        description,
        created_at,
        file_path,
        status,
        grade,
        max_grade,
        notes
    FROM submissions
    WHERE student_id = ?
    ORDER BY created_at DESC
");

$stmt->bind_param('i', $studentId);
$stmt->execute();

$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

foreach ($rows as &$row) {
    $row['grade'] = $row['grade'] !== null
        ? (float)$row['grade'] : null;

    $row['max_grade'] = $row['max_grade'] !== null
        ? (float)$row['max_grade'] : null;
}

echo json_encode($rows, JSON_UNESCAPED_UNICODE);

$stmt->close();
?>
