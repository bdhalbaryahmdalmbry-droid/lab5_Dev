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

$message = "";

// رسائل العمليات
if (isset($_GET["deleted"])) {
    if ($_GET["deleted"] == "success") {
        $message = "تم حذف المستخدم بنجاح.";
    } elseif ($_GET["deleted"] == "not_found") {
        $message = "المستخدم غير موجود.";
    } elseif ($_GET["deleted"] == "error") {
        $message = "حدث خطأ أثناء الحذف.";
    }
}

// إضافة مستخدم جديد
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_user"])
) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $account_type = $_POST["account_type"];

    if (
        $username === "" ||
        strlen($password) < 8 ||
        !in_array($account_type, ["admin", "enduser"], true)
    ) {

        $message = "يرجى إدخال بيانات صحيحة.";

    } else {

        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO users
                (username, password, account_type)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $username,
            $hashed_password,
            $account_type
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "تم إنشاء المستخدم بنجاح.";
        } else {
            $message = "اسم المستخدم موجود مسبقاً أو حدث خطأ.";
        }

        mysqli_stmt_close($stmt);
    }
}

// جلب المستخدمين
$result = mysqli_query(
    $conn,
    "SELECT id, username, account_type
     FROM users
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>إدارة المستخدمين</title>

<style>

body {
    font-family: Arial;
    background: #eef1f5;
    padding: 25px;
}

.container {
    max-width: 850px;
    margin: auto;
}

h2 {
    text-align: center;
    color: #2864b4;
}

form {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

input, select {
    width: 95%;
    padding: 12px;
    margin: 10px 0;
}

button {
    background: #168b50;
    color: white;
    padding: 12px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

table {
    width: 100%;
    background: white;
    border-collapse: collapse;
}

th, td {
    padding: 13px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background: #2864b4;
    color: white;
}

.message {
    text-align: center;
    color: green;
}

.delete {
    background: red;
}

.edit {
    background: #e6a000;
    color: white;
    padding: 10px 15px;
    text-decoration: none;
    border-radius: 5px;
    display: inline-block;
    margin: 3px;
}

.back {
    display: inline-block;
    background: #2864b4;
    color: white;
    padding: 10px;
    text-decoration: none;
    border-radius: 5px;
}

</style>
</head>

<body>

<div class="container">

<h2>إدارة المستخدمين</h2>

<p class="message">
<?= htmlspecialchars($message) ?>
</p>

<!-- إضافة مستخدم جديد -->

<form method="POST">

<h3>إضافة مستخدم جديد</h3>

<label>اسم المستخدم</label>

<input type="text" name="username" required>

<label>كلمة المرور</label>

<input
type="password"
name="password"
minlength="8"
required
>

<label>نوع الحساب</label>

<select name="account_type" required>
<option value="enduser">مستخدم عادي</option>
<option value="admin">مدير</option>
</select>

<button type="submit" name="add_user">
إضافة المستخدم
</button>

</form>

<!-- جدول المستخدمين -->

<h3>قائمة المستخدمين</h3>

<table>

<tr>
<th>رقم المستخدم</th>
<th>اسم المستخدم</th>
<th>نوع الحساب</th>
<th>العمليات</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= (int)$row["id"] ?></td>

<td>
<?= htmlspecialchars($row["username"]) ?>
</td>

<td>
<?= $row["account_type"] === "admin"
    ? "مدير"
    : "مستخدم عادي" ?>
</td>

<td>

<?php if (
    (int)$row["id"] !== (int)$_SESSION["user_id"]
): ?>

<!-- زر التعديل -->

<a
href="edit_user.php?id=<?= (int)$row["id"] ?>"
class="edit"
>
تعديل
</a>

<!-- زر الحذف -->

<form
method="POST"
action="delete_user.php"
onsubmit="return confirm('هل أنت متأكد من حذف المستخدم؟')"
>

<input
type="hidden"
name="id"
value="<?= (int)$row["id"] ?>"
>

<button
type="submit"
name="delete_user"
class="delete"
>
حذف
</button>

</form>

<?php else: ?>

مدير الحساب الحالي

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

<br><br>

<a href="dashboard.php" class="back">
العودة إلى لوحة التحكم
</a>

</div>

</body>
</html>