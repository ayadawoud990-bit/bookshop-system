<?php
class UIF_acade {
    public function showMessage($msg) {
        echo "<script>alert('$msg');</script>";
    }

    public function redirectTo($page) {
        header("Location: $page");
    }
}
?>