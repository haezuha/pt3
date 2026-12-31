<?php
 
class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;
 
    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }
 
    // Go back to the order's detail page
    private function backToOrder($orderNum) {
        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }
        
 
        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }
            // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash" => $flash
        ]);
    }
 
    public function save() {
        $data = $_POST;
        $this->detailModel->create($data);
 
        $this->flash("Order detail created successfully.");
        $this->backToOrder($data['order_num']);
    }
 
    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
 
        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }
 
    public function update() {
        $data = $_POST;
        $this->detailModel->update($data);
 
        $this->flash("Order detail updated successfully.");
        $this->backToOrder($data['order_num']);
    }
 
    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $this->detailModel->delete($id);
 
        $this->flash("Order detail deleted successfully.");
        $this->backToOrder($detail['fld_order_num']);
    }
}
 
?>