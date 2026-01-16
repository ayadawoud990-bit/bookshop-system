<?php
class DatabaseConnection {
    private $host = "localhost";
    private $databaseName = "bookshop_db";
    private $username = "root";
    private $password = "";
    private $conn;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->databaseName);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }

    public function executeQuery($sql) {
        return $this->conn->query($sql);
    }
}
?>