<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) ||
    $_SESSION["account_type"] !== "admin") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("رقم المنتج غير صحيح");
}

$id = (int) $_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("المنتج غير موجود");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["product_name"]);
    $price = $_POST["price"];
    $coupon = $_POST["discount_coupon"];
    $remaining = $_POST["remaining_amount"];

    if ($name === "" || !is_numeric($price) ||
        !is_numeric($coupon) || !is_numeric($remaining) ||
        $price < 0 || $coupon < 0 || $remaining < 0) {

        $message = "يرجى إدخال بيانات صحيحة.";

    } else {

        $image = $product["product_image"];
        $newImage = null;

        if (isset($_FILES["product_image"]) &&
            $_FILES["product_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

            $allowed = ["jpg", "jpeg", "png", "webp"];

            $extension = strtolower(
                pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION)
            );

            if ($_FILES["product_image"]["error"] !== UPLOAD_ERR_OK ||
                !in_array($extension, $allowed) ||
                $_FILES["product_image"]["size"] > 2 * 1024 * 1024 ||
                getimagesize($_FILES["product_image"]["tmp_name"]) === false) {

                $message = "الصورة غير صالحة أو حجمها أكبر من 2MB.";

            } else {

                $newImage = "uploads/" . uniqid("product_", true) . "." . $extension;

                if (!move_uploaded_file(
                    $_FILES["product_image"]["tmp_name"],
                    $newImage
                )) {
                    $message = "تعذر رفع الصورة.";
                    $newImage = null;
                } else {
                    $image = $newImage;
                }
            }
        }

        if ($message === "") {

            $sql = "UPDATE products SET
                    product_name = ?,
                    price = ?,
                    discount_coupon = ?,
                    remaining_amount = ?,
                    product_image = ?
                    WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sdddsi",
                $name,
                $price,
                $coupon,
                $remaining,
                $image,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                if ($newImage !== null &&
                    !empty($product["product_image"]) &&
                    is_file($product["product_image"])) {

                    unlink($product["product_image"]);
                }

                header("Location: products.php");
                exit();

            } else {

                if ($newImage !== null && is_file($newImage)) {
                    unlink($newImage);
                }

                $message = "حدث خطأ أثناء تحديث المنتج.";
            }
        }
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="UTF-8">
<title>تعديل المنتجات</title><style>
body {
    font-family: Arial;
    background: #e9edf5;
}

.container {
    width: 450px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
}

h2 {
    text-align: center;
    color: #2864b4;
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 95%;
    padding: 10px;
    margin-top: 7px;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #168b50;
    color: white;
    border: none;
    cursor: pointer;
}

img {
    width: 100px;
    display: block;
    margin-top: 10px;
}

.message {
    color: red;
    text-align: center;
}
</style></head><body><div class="container"><h2>واجهة تعديل المنتجات</h2><p class="message">
<?= htmlspecialchars($message) ?>
</p><form method="POST" enctype="multipart/form-data"><label>اسم المنتج</label>
<input type="text" name="product_name"
value="<?= htmlspecialchars($product['product_name']) ?>" required>

<label>سعر المنتج</label>
<input type="number" name="price" min="0" step="0.01"
value="<?= htmlspecialchars($product['price']) ?>" required>

<label>كوبون الخصم</label>
<input type="number" name="discount_coupon" min="0" step="0.01"
value="<?= htmlspecialchars($product['discount_coupon']) ?>" required>

<label>المبلغ المتبقي</label>
<input type="number" name="remaining_amount" min="0" step="0.01"
value="<?= htmlspecialchars($product['remaining_amount']) ?>" required>

<label>صورة المنتج الحالية</label>

<?php if (!empty($product["product_image"])): ?><img src="<?= htmlspecialchars($product["product_image"]) ?>">

<?php endif; ?><label>اختيار صورة جديدة (اختياري)</label>
<input type="file" name="product_image"
accept="image/jpeg,image/png,image/webp">

<button type="submit">تحديث المنتج</button>

</form></div></body>
</html>