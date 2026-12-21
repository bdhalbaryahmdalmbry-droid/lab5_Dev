<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["account_type"] = $user["account_type"];

            if ($user["account_type"] == "admin") {
                header("Location: dashboard.php");
                exit();
            } else {
                header("Location: products.php");
                exit();
            }

        } else {
            $error = "كلمة المرور غير صحيحة";
        }

    } else {
        $error = "اسم المستخدم غير موجود";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>

    <style>
        body {
            font-family: Arial;
            background: #e9edf5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 12px;
            box-shadow: 0 0 10px #aaa;
            text-align: center;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2864b4;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>تسجيل الدخول</h2>

    <form method="POST" autocomplete="off">

        <input type="text"
               name="username"
               placeholder="اسم المستخدم"
               autocomplete="off"
               autocapitalize="none"
               spellcheck="false"
               required>

        <input type="password"
               name="password"
               placeholder="كلمة المرور"
               autocomplete="new-password"
               readonly
               onfocus="this.removeAttribute('readonly')"
               required>

        <button type="submit">دخول</button>

    </form>

    <p class="error">
        <?= htmlspecialchars($error) ?>
    </p>

</div>

</body>
</html>