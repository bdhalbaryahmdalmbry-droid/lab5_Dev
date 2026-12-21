<?php
session_start();
require_once "db.php";

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["account_type"] !== "admin"
) {
    header("Location: login.php");
    exit();
}

if (
    $_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST["id"]) ||
    !ctype_digit($_POST["id"])
) {
    die("رقم المنتج غير صحيح");
}

$id = (int) $_POST["id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT product_image FROM products WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("المنتج غير موجود");
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM products WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    $image = $product["product_image"];

    if (
        !empty($image) &&
        strpos($image, "uploads/") === 0 &&
        is_file($image)
    ) {
        unlink($image);
    }

    header("Location: products.php");
    exit();

} else {
    die("حدث خطأ أثناء حذف المنتج");
}
?>