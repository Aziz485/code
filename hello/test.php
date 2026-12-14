<?php
require_once "db.php";

$result = $conn->query("SELECT * FROM students");

if ($result) {
    echo "<h3>قاعدة البيانات متصلة وجدول الطلاب موجود بنسبة 100%!</h3>";
    echo "عدد الطلاب المسجلين حالياً: " . $result->num_rows . "<br><hr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "الاسم: " . $row['name'] . " | البريد: " . $row['email'] . "<br>";
    }
} else {
    echo "يوجد خطأ في الاتصال أو أن جدول students غير موجود: " . $conn->error;
}
?>