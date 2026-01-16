<?php
class AuthController {
    public function validateLogin($user, $pass) {
        $db = new DatabaseConnection();
        $conn = $db->connect();
        
        // حماية بسيطة من SQL Injection
        $user = $conn->real_escape_string($user);
        $pass = $conn->real_escape_string($pass);

        $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
        $result = $db->executeQuery($sql);

        return ($result && $result->num_rows > 0);
    }
}
?>