<?php

session_start();

require_once "db.php";

// التحقق من صلاحيات المدير
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["account_type"]) ||
    $_SESSION["account_type"] !== "admin"
) {

    header("Location: login.php");
    exit();
}

// التأكد من أن الطلب POST
if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["id"])
) {

    header("Location: users.php");
    exit();
}

// الحصول على رقم المستخدم
$id = intval($_POST["id"]);

$current_admin = intval($_SESSION["user_id"]);

// منع حذف الحساب الحالي
if ($id <= 0 || $id === $current_admin) {

    header("Location: users.php?deleted=error");
    exit();
}

// تنفيذ الحذف
$sql = "DELETE FROM users WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        header("Location: users.php?deleted=success");

    } else {

        header("Location: users.php?deleted=not_found");
    }

} else {

    header("Location: users.php?deleted=error");
}

mysqli_stmt_close($stmt);

exit();

?>