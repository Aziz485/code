
<?php
session_start();
require 'db.php';

header('Content-Type: application/json; charset=utf-8');

// السماح للطالب المسجل بالدخول فقط
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'student'
) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'غير مصرح لك'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// جلب جميع المعلمين
$stmt = $conn->prepare("
    SELECT id, name
    FROM teachers
    ORDER BY name ASC
");

$stmt->execute();

$result = $stmt->get_result();

$teachers = [];

while ($row = $result->fetch_assoc()) {
    $teachers[] = $row;
}

echo json_encode([
    'success' => true,
    'teachers' => $teachers
], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
