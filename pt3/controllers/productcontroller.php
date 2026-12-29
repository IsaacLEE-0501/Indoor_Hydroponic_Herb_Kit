<?php
 
class ProductController extends Controller {
    private $model;
 
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->model = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = ['message' => $message, 'context' => $context];
    }
 
    public function index() {
        $records = $this->model->readAll();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("products", ["products" => $records, "flash" => $flash]);
    }

    public function edit($id) {
        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    public function save() {
        $data = $_POST;
        $productNum = $data['product_num'] ?? '';
        if ($productNum !== '' && $this->model->readById($productNum)) {
            $this->view("products", [
                "products" => $this->model->readAll(),
                "formData" => $data,
                "formError" => "This Product ID already exists. Please enter a different Product ID."
            ]);
            return;
        }

        try {
            $this->model->create($data);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $this->view("products", [
                "products" => $this->model->readAll(),
                "formData" => $data,
                "formError" => "This Product ID already exists. Please enter a different Product ID."
            ]);
            return;
        }
        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    public function update() {
        $data = $_POST;
        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}
?>
