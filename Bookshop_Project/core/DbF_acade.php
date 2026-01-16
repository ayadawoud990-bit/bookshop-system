<?php
require_once 'DatabaseConnection.php';

class DbF_acade {
    private $db;

    public function __construct() {
        $this->db = new DatabaseConnection();
    }

    public function query($sql) {
        $this->db->connect();
        return $this->db->executeQuery($sql);
    }
}
?>