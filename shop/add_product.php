<?php
session_start();
require_once "db.php";

// التأكد من أن المستخدم مدير
if (!isset($_SESSION["user_id"]) ||
    $_SESSION["account_type"] !== "admin") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["product_name"]);
    $price = $_POST["price"];
    $coupon = $_POST["discount_coupon"];
    $remaining = $_POST["remaining_amount"];

    if (!is_numeric($price) || !is_numeric($coupon) ||
        !is_numeric($remaining) || $price < 0 ||
        $coupon < 0 || $remaining < 0) {

        $message = "يرجى إدخال مبالغ صحيحة.";

    } elseif ($_FILES["product_image"]["error"] !== UPLOAD_ERR_OK) {

        $message = "يرجى اختيار صورة للمنتج.";

    } else {

        $allowed = ["jpg", "jpeg", "png", "webp"];
        $extension = strtolower(
            pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $allowed) ||
            $_FILES["product_image"]["size"] > 2 * 1024 * 1024 ||
            getimagesize($_FILES["product_image"]["tmp_name"]) === false) {

            $message = "الصورة غير صالحة أو حجمها أكبر من 2MB.";

        } else {

            $image_name = uniqid("product_", true) . "." . $extension;
            $image_path = "uploads/" . $image_name;

            if (move_uploaded_file(
                $_FILES["product_image"]["tmp_name"],
                $image_path
            )) {

                $sql = "INSERT INTO products
                (product_name, price, discount_coupon,
                remaining_amount, product_image)
                VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                mysqli_stmt_bind_param(
                    $stmt,
                    "sddds",
                    $name,
                    $price,
                    $coupon,
                    $remaining,
                    $image_path
                );

                if (mysqli_stmt_execute($stmt)) {

                    $message = "تمت إضافة المنتج بنجاح!";

                } else {

                    unlink($image_path);
                    $message = "حدث خطأ أثناء حفظ المنتج.";
                }

            } else {

                $message = "تعذر رفع الصورة.";
            }
        }
    }
}
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="UTF-8">
<title>إضافة منتج</title><style>
body {
    font-family: Arial;
    background: #e9edf5;
}

.container {
    width: 450px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 10px #aaa;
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
    border: 1px solid #ccc;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #168b50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.message {
    text-align: center;
    color: green;
}

a {
    display: block;
    text-align: center;
    margin-top: 20px;
}
</style></head><body><div class="container"><h2>واجهة إضافة منتج</h2><p class="message">
<?php echo htmlspecialchars($message); ?>
</p><form method="POST" enctype="multipart/form-data"><label>اسم المنتج</label>
<input type="text" name="product_name" required>

<label>سعر المنتج</label>
<input type="number" name="price" min="0" step="0.01" required>

<label>كوبون الخصم</label>
<input type="number" name="discount_coupon" min="0" step="0.01" value="0" required>

<label>المبلغ المتبقي</label>
<input type="number" name="remaining_amount" min="0" step="0.01" required>

<label>صورة المنتج</label>
<input type="file" name="product_image"
accept="image/jpeg,image/png,image/webp" required>

<button type="submit">حفظ المنتج</button>

</form><a href="dashboard.php">العودة إلى لوحة التحكم</a>

</div></body>
</html>