<?php
// تأكد من المسار الصحيح للـ Facade
require_once '../controllers/AIF_acade.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['sell_book'])) {
    
    $facade = new AIF_acade();
    $bookId = $_POST['book_id'];
    $quantity = $_POST['quantity'];

    $invoice = $facade->processSale($bookId, $quantity);

    if ($invoice) {
        echo "<div style='border: 2px solid #333; padding: 20px; width: 350px; margin: 20px auto; font-family: Arial;'>";
        echo "<h2 style='text-align:center;'>فاتورة مبيعات مكتبة</h2>";
        echo "<p><strong>التاريخ:</strong> " . $invoice['date'] . "</p>";
        echo "<hr>";
        echo "<p><strong>الكتاب:</strong> " . $invoice['title'] . "</p>";
        echo "<p><strong>الكمية:</strong> " . $invoice['qty'] . "</p>";
        echo "<p><strong>السعر للوحدة:</strong> " . $invoice['price'] . " $</p>";
        echo "<hr>";
        echo "<h3 style='color: green;'>الإجمالي: " . $invoice['total'] . " $</h3>";
        echo "<button onclick='window.print()'>طباعة الفاتورة</button>";
        echo " <a href='DashboardPage.php'>عودة</a>";
        echo "</div>";
    } else {
        echo "<h3>خطأ: لم يتم العثور على الكتاب. تأكد من وجوده في قاعدة البيانات.</h3>";
        echo "<a href='DashboardPage.php'>عودة</a>";
    }
} else {
    // في حال تم الدخول للصفحة مباشرة دون إرسال بيانات
    echo "<h2>عفواً، لا يمكن الوصول لهذه الصفحة مباشرة.</h2>";
    echo "<a href='DashboardPage.php'>اذهب للوحة التحكم لإجراء عملية بيع</a>";
}
?>