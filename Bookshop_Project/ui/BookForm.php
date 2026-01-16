<?php
require_once '../controllers/AIF_acade.php';
require_once '../controllers/BookManager.php';

if (isset($_POST['add_book'])) {
    $bm = new BookManager();
    $result = $bm->addBook($_POST['title'], $_POST['author'], $_POST['price'], 10);
    
    if ($result) {
        echo "تمت إضافة الكتاب بنجاح. <a href='DashboardPage.php'>عودة</a>";
    }
}
?>