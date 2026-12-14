
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");
header("Cache-Control: no-store, no-cache, must-revalidate");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "طريقة الطلب غير مسموحة"
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

// التحقق من الجلسة
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "student"
) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "يجب تسجيل الدخول"
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

// رقم الطالب المسجل دخوله
$id = (int) $_SESSION["user_id"];

// جلب بيانات الطالب
$stmt = $conn->prepare(
    "SELECT id, name, email, created_at
     FROM students
     WHERE id = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "خطأ في تجهيز الاستعلام"
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    http_response_code(404);

    echo json_encode([
        "success" => false,
        "message" => "الطالب غير موجود"
    ], JSON_UNESCAPED_UNICODE);

    exit();
}

// إرسال البيانات بدون كلمة المرور
echo json_encode([
    "success" => true,

    "student" => [
        "id" => $student["id"],
        "name" => $student["name"],
        "email" => $student["email"],
        "created_at" => $student["created_at"]
    ]

], JSON_UNESCAPED_UNICODE);

?>
