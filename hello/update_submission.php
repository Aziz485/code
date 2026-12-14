
<?php
session_start();
require 'db.php';

header('Content-Type: application/json; charset=utf-8');

// التحقق من جلسة الدكتور
if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'doctor'
) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'message' => 'يجب تسجيل الدخول']);
    exit;
}

$teacherId = (int) $_SESSION['user_id'];

$in = json_decode(file_get_contents('php://input'), true);

$id = (int)($in['id'] ?? 0);
$status = $in['status'] ?? '';
$grade = (isset($in['grade']) && $in['grade'] !== '')
    ? (float)$in['grade']
    : null;
$notes = trim($in['notes'] ?? '');

if (!$id || !in_array($status, ['pending', 'accepted', 'rejected'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'بيانات غير صحيحة']);
    exit;
}

// تحديث تقييم التسليم الخاص بهذا الدكتور فقط
$stmt = $conn->prepare("
    UPDATE submissions
    SET status = ?, grade = ?, notes = ?
    WHERE id = ? AND teacher_id = ?
");

$stmt->bind_param('sdsii', $status, $grade, $notes, $id, $teacherId);
$stmt->execute();

echo json_encode([
    'ok' => true,
    'updated' => $stmt->affected_rows > 0
], JSON_UNESCAPED_UNICODE);

$stmt->close();
?>
