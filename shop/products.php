<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$isAdmin = ($_SESSION["account_type"] === "admin");

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>عرض منتجات المحل</title>

<style>

body {
    font-family: Arial;
    background: #eef1f5;
    padding: 20px;
}

h2 {
    text-align: center;
    color: #2864b4;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
    margin-top: 30px;
}

th, td {
    border: 1px solid #ccc;
    padding: 15px;
    text-align: center;
}

th {
    background: #2864b4;
    color: white;
}

img {
    width: 80px;
    height: 70px;
    object-fit: cover;
}

a {
    text-decoration: none;
    padding: 7px 12px;
    border-radius: 5px;
    color: white;
}

.edit {
    background: orange;
}

.delete {
    background: red;
}

.back {
    background: #2864b4;
}

</style>
</head>

<body>

<h2>واجهة عرض منتجات المحل</h2>

<table>

<tr>
    <th>اسم المنتج</th>
    <th>سعر المنتج</th>
    <th>كوبون الخصم</th>
    <th>المبلغ المتبقي</th>
    <th>صورة المنتج</th>

    <?php if ($isAdmin): ?>
        <th>العمليات</th>
    <?php endif; ?>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

    <td>
        <?= htmlspecialchars($row["product_name"]) ?>
    </td>

    <td>
        <?= htmlspecialchars($row["price"]) ?>
    </td>

    <td>
        <?= htmlspecialchars($row["discount_coupon"]) ?>
    </td>

    <td>
        <?= htmlspecialchars($row["remaining_amount"]) ?>
    </td>

    <td>
        <?php if ($row["product_image"]): ?>
            <img src="<?= htmlspecialchars($row["product_image"]) ?>">
        <?php endif; ?>
    </td>

    <?php if ($isAdmin): ?>

    <td>
        <a class="edit"
           href="edit_product.php?id=<?= $row['id'] ?>">
           تعديل
        </a>
<form method="POST" action="delete_product.php"
      onsubmit="return confirm('هل تريد حذف المنتج؟')">

    <input type="hidden" name="id"
           value="<?= $row['id'] ?>">

    <button type="submit"
            style="background:red;color:white;padding:8px;border:0;cursor:pointer;">
        حذف
    </button>

</form>
    </td>

    <?php endif; ?>

</tr>

<?php endwhile; ?>

</table>

<br>

<?php if ($isAdmin): ?>

<a class="back" href="dashboard.php">
العودة إلى لوحة التحكم
</a>

<?php endif; ?>

</body>
</html>