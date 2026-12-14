
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!empty($email) && !empty($password) && !empty($role)) {

        // تسجيل دخول الطالب
        if ($role === 'student') {

            $stmt = $conn->prepare(
                "SELECT id, name, email, password FROM students WHERE email = ?"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($student = $result->fetch_assoc()) {

                if (
                    password_verify($password, $student['password']) ||
                    $password === $student['password']
                ) {
                    $_SESSION['user_id'] = $student['id'];
                    $_SESSION['role'] = 'student';
                    $_SESSION['name'] = $student['name'];
                    $_SESSION['email'] = $student['email'];

                    $stmt->close();

                    header("Location: student.html");
                    exit();
                }
            }

            $stmt->close();

        // تسجيل دخول الدكتور
        } elseif ($role === 'teacher') {

            $stmt = $conn->prepare(
                "SELECT id, name, email, password FROM teachers WHERE email = ? LIMIT 1"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($doctor = $result->fetch_assoc()) {

                if (
                    password_verify($password, $doctor['password']) ||
                    $password === $doctor['password']
                ) {
                    $_SESSION['user_id'] = $doctor['id'];
                    $_SESSION['role'] = 'doctor';
                    $_SESSION['name'] = $doctor['name'];
                    $_SESSION['email'] = $doctor['email'];

                    $stmt->close();

                    header("Location: doctor.html");
                    exit();
                }
            }

            $stmt->close();
        }
    }

    echo "<script>
        alert('البريد الإلكتروني أو كلمة المرور أو نوع الحساب غير صحيح!');
        window.location.href = 'index.html';
    </script>";

    exit();
}

header("Location: index.html");
exit();
?>


