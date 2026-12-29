<?php
 
class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;
 
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }
 
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }
 
        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }
        $_SESSION['current_order_num'] = $orderNum;
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("orderdetails", [
            "flash"    => $flash,
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }
 
    public function save() {
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $data = $_POST;
        $this->detailModel->create($data);
        $this->flash('Order detail added successfully.', 'success');
 
        $this->index($_SESSION['current_order_num']);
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
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $data = $_POST;
        $this->detailModel->update($data);
        $this->flash('Order detail updated successfully.', 'success');
 
        $this->index($_SESSION['current_order_num']);
    }
 
    public function delete($id) {
        if (session_status() === PHP_SESSION_NONE) session_start();
 
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $this->detailModel->delete($id);
        $this->flash('Order detail deleted successfully.', 'danger');
 
        $this->index($_SESSION['current_order_num']);
    }
}
 
?>
