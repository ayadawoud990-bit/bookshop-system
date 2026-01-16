<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../controllers/AIF_acade.php';

session_start();

if (isset($_POST['login_btn'])) {
    $facade = new AIF_acade();
    if ($facade->login($_POST['user'], $_POST['pass'])) {
        $_SESSION['user'] = $_POST['user'];
        header("Location: DashboardPage.php");
        exit();
    } else {
        $error = "بيانات الدخول غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html dir="rtl">
<body>
    <h2>تسجيل الدخول - نظام المكتبة</h2>
    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <form method="POST">
        المستخدم: <input type="text" name="user" required><br><br>
        كلمة المرور: <input type="password" name="pass" required><br><br>
        <button type="submit" name="login_btn">دخول</button>
    </form>
</body>
</html>