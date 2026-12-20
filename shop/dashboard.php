<?php
session_start();

// التأكد أن المستخدم سجل الدخول
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// التأكد أن المستخدم مدير
if ($_SESSION["account_type"] !== "admin") {
    header("Location: products.php");
    exit();
}
?><!DOCTYPE html><html lang="ar" dir="rtl"><head>
<meta charset="UTF-8">
<title>لوحة التحكم</title><style>
body {
    margin: 0;
    font-family: Arial;
    background: #eee;
}

.sidebar {
    width: 280px;
    height: 100vh;
    background: #222;
    color: white;
    text-align: center;
    float: right;
}

h2 {
    padding: 30px;
}

a {
    display: block;
    padding: 15px;
    background: #2864b4;
    color: white;
    text-decoration: none;
    margin: 3px;
}

a:hover {
    background: #174477;
}

.content {
    margin-right: 300px;
    padding: 30px;
}
</style></head><body><div class="sidebar"><h2>لوحة التحكم</h2>

<a href="add_product.php">إضافة منتج</a>

<a href="users.php">إدارة المستخدمين</a>

<a href="products.php">عرض المنتجات</a>

<a href="logout.php">تسجيل خروج</a>

</div><div class="content"><h1>مرحباً بك في لوحة التحكم</h1>

<h3>
    أهلاً <?php echo htmlspecialchars($_SESSION["username"]); ?>
</h3>

<p>يمكنك إدارة منتجات المتجر والمستخدمين من القائمة الجانبية.</p>

</div></body>
</html>