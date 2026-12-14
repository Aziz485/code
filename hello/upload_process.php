
<?php
session_start();
require_once "db.php";

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'student'
) {
    header("Location: index.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: upload.html");
    exit();
}

$student_id = (int) $_SESSION['user_id'];
$teacher_id = filter_input(INPUT_POST, 'teacher_id', FILTER_VALIDATE_INT);

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');

// التحقق من العنوان
if ($title === '') {
    header("Location: upload.html?error=title");
    exit();
}

// التحقق من اختيار المعلم
if (!$teacher_id || $teacher_id <= 0) {
    header("Location: upload.html?error=teacher");
    exit();
}

// التأكد من وجود المعلم في قاعدة البيانات
$stmt = $conn->prepare("
    SELECT id
    FROM teachers
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $teacher_id);
$stmt->execute();

$teacher = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$teacher) {
    header("Location: upload.html?error=teacher");
    exit();
}

// التقرير اختياري
$file_path = null;
$saved_file = null;

if (
    isset($_FILES['report_file']) &&
    $_FILES['report_file']['error'] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES['report_file']['error'] !== UPLOAD_ERR_OK) {
        header("Location: upload.html?error=upload");
        exit();
    }

    // الحد الأقصى 10 ميجابايت
    if ($_FILES['report_file']['size'] > 10 * 1024 * 1024) {
        header("Location: upload.html?error=size");
        exit();
    }

    // التحقق من نوع الملف
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['report_file']['tmp_name']);

    $extension = strtolower(
        pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION)
    );

    if ($mime !== 'application/pdf' || $extension !== 'pdf') {
        header("Location: upload.html?error=type");
        exit();
    }

    // إنشاء مجلد التقارير
    $upload_dir = __DIR__ . "/uploads/reports/";

    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            header("Location: upload.html?error=folder");
            exit();
        }
    }

    // اسم عشوائي للملف
    $file_name = bin2hex(random_bytes(16)) . ".pdf";
    $destination = $upload_dir . $file_name;

    if (!move_uploaded_file(
        $_FILES['report_file']['tmp_name'],
        $destination
    )) {
        header("Location: upload.html?error=save");
        exit();
    }

    $saved_file = $destination;
    $file_path = "uploads/reports/" . $file_name;
}

// حفظ الطلب
$stmt = $conn->prepare("
    INSERT INTO submissions
    (
        student_id,
        teacher_id,
        title,
        description,
        file_path,
        status
    )
    VALUES (?, ?, ?, ?, ?, 'pending')
");

if (!$stmt) {
    if ($saved_file !== null) {
        unlink($saved_file);
    }

    header("Location: upload.html?error=database");
    exit();
}

$stmt->bind_param(
    "iisss",
    $student_id,
    $teacher_id,
    $title,
    $description,
    $file_path
);

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    header("Location: upload.html?success=1");
    exit();

} else {

    if ($saved_file !== null) {
        unlink($saved_file);
    }

    $stmt->close();
    $conn->close();

    header("Location: upload.html?error=database");
    exit();
}
?>
