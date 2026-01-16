<?php
// تأكد من أن المسارات صحيحة كما عدلناها سابقاً
require_once '../core/DatabaseConnection.php';
require_once 'AuthController.php';
require_once 'saleManager.php';

class AIF_acade {
    private $authController;
    private $saleManager;

    // القوس هنا يجب أن يفتح ويغلق بشكل صحيح
    public function __construct() {
        $this->authController = new AuthController();
        $this->saleManager = new saleManager();
    }

    // واجهة موحدة لعملية الدخول
    public function login($username, $password) {
        return $this->authController->validateLogin($username, $password);
    }

    // واجهة موحدة لعملية البيع
    public function processSale($bookId, $qty) {
        return $this->saleManager->generateInvoice($bookId, $qty);
    }
} // تأكد من وجود هذا القوس لإغلاق الكلاس
?>