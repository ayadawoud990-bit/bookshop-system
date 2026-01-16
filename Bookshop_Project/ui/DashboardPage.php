<?php
session_start();
if(!isset($_SESSION['user'])) { header("Location: LoginPage.php"); exit(); }
?>
<!DOCTYPE html>
<html dir="rtl">
<body>
    <h1>لوحة تحكم المكتبة</h1>
    <p>مرحباً بك: <?php echo $_SESSION['user']; ?></p>
    <hr>
    <h3>إصدار فاتورة بيع</h3>
    <form action="InvoiceAction.php" method="POST">
        رقم الكتاب (ID): <input type="number" name="book_id" required>
        الكمية: <input type="number" name="quantity" required>
        <button type="submit" name="sell_book">إصدار الفاتورة</button>
    </form>
    <br>
    <a href="logout.php">تسجيل الخروج</a>
</body>
</html>