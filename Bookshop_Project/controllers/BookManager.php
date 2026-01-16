<?php
class BookManager {
    private $bookList = [];

    public function addBook($title, $author, $price, $quantity) {
        $db = new DatabaseConnection();
        $db->connect();
        $sql = "INSERT INTO books (title, author, price, quantity) VALUES ('$title', '$author', $price, $quantity)";
        return $db->executeQuery($sql);
    }

    public function searchBook($title) {
        $db = new DatabaseConnection();
        $db->connect();
        $sql = "SELECT * FROM books WHERE title LIKE '%$title%'";
        return $db->executeQuery($sql);
    }
}
?>