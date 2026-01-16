<?php
class saleManager {
    private $dailyRevenue = 0;

    public function generateInvoice($bookId, $quantity) {
        $db = new DatabaseConnection();
        $db->connect();

        $sql = "SELECT title, price FROM books WHERE id = $bookId";
        $result = $db->executeQuery($sql);
        $book = $result->fetch_assoc();

        if ($book) {
            $total = $book['price'] * $quantity;
            $this->dailyRevenue += $total; // تحديث الإيرادات
            
            return [
                "title" => $book['title'],
                "qty" => $quantity,
                "price" => $book['price'],
                "total" => $total,
                "date" => date("Y-m-d H:i:s")
            ];
        }
        return null;
    }
}
?>