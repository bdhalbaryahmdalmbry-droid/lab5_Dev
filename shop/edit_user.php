<?php
session_start();
require_once "db.php";

// التأكد من تسجيل الدخول وأن المستخدم مدير
if (!isset($_SESSION["user_id"]) || $_SESSION["account_type"] != "admin") {
    header("Location: login.php");
    exit;
}

// التأكد من وجود رقم المستخدم
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: users.php");
    exit;
}

$id = (int) $_GET["id"];

// جلب بيانات المستخدم
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("المستخدم غير موجود");
}

$message = "";

// عند الضغط على زر التحديث
if (isset($_POST["update_user"])) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $account_type = $_POST["account_type"];

    if ($username == "") {
        $message = "يرجى إدخال اسم المستخدم";
    } elseif (!in_array($account_type, ["admin", "enduser"])) {
        $message = "نوع الحساب غير صحيح";
    } else {

        // منع تكرار اسم المستخدم
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE username = ? AND id != ?"
        );

        mysqli_stmt_bind_param($check, "si", $username, $id);
        mysqli_stmt_execute($check);

        $check_result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "اسم المستخدم موجود مسبقاً";
        } else {

            // حماية حساب المدير الحالي من تغيير نوعه
            if ($id == $_SESSION["user_id"]) {
                $account_type = "admin";
            }

            if ($password != "") {

                if (strlen($password) < 8) {
                    $message = "كلمة المرور يجب أن تكون 8 أحرف على الأقل";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    $update = mysqli_prepare(
                        $conn,
                        "UPDATE users SET username = ?, password = ?, account_type = ? WHERE id = ?"
                    );

                    mysqli_stmt_bind_param(
                        $update,
                        "sssi",
                        $username,
                        $hashed_password,
                        $account_type,
                        $id
                    );

                    if (mysqli_stmt_execute($update)) {
                        if ($id == $_SESSION["user_id"]) {
                            $_SESSION["username"] = $username;
                        }

                        header("Location: users.php");
                        exit;
                    } else {
                        $message = "حدث خطأ أثناء التحديث";
                    }
                }

            } else {

                // إذا ترك كلمة المرور فارغة تبقى القديمة كما هي
                $update = mysqli_prepare(
                    $conn,
                    "UPDATE users SET username = ?, account_type = ? WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "ssi",
                    $username,
                    $account_type,
                    $id
                );

                if (mysqli_stmt_execute($update)) {
                    if ($id == $_SESSION["user_id"]) {
                        $_SESSION["username"] = $username;
                    }

                    header("Location: users.php");
                    exit;
                } else {
                    $message = "حدث خطأ أثناء التحديث";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات المستخدم</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            width: 400px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message {
            color: red;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>تعديل بيانات المستخدم</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>اسم المستخدم:</label>

        <input
            type="text"
            name="username"
            value="<?php echo htmlspecialchars($user["username"]); ?>"
            required
        >

        <label>كلمة المرور الجديدة:</label>

        <input
            type="password"
            name="password"
            placeholder="اتركها فارغة إذا لم ترد تغييرها"
        >

        <label>نوع الحساب:</label>

        <select name="account_type">

            <option value="admin"
                <?php if ($user["account_type"] == "admin") echo "selected"; ?>>
                مدير
            </option>

            <option value="enduser"
                <?php if ($user["account_type"] == "enduser") echo "selected"; ?>>
                مستخدم
            </option>

        </select>

        <button type="submit" name="update_user">
            تحديث البيانات
        </button>

    </form>

    <a href="users.php">العودة إلى إدارة المستخدمين</a>

</div>

</body>
</html>