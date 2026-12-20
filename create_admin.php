<?php

require_once "db.php";

$username = "admin";
$password = "Admin12345!";
$account_type = "admin";

// تشفير كلمة المرور
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// التحقق من وجود المستخدم
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM users WHERE username = ?"
);

mysqli_stmt_bind_param($check, "s", $username);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);

if (mysqli_num_rows($result) > 0) {

    echo "حساب المدير موجود مسبقاً";

} else {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password, account_type)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $username,
        $hashed_password,
        $account_type
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "تم إنشاء حساب المدير بنجاح!";
    } else {
        echo "حدث خطأ أثناء إنشاء الحساب";
    }
}

?>