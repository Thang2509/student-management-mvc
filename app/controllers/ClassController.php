<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';
class ClassController {
    private $db;
    private $classModel;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }
    public function index() {
        $classes = $this->classModel->all();
        // Thông báo một lần (flash) sau khi thêm / sửa / xóa
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        require_once __DIR__ . '/../views/classes/index.php';
    }
    public function create() {
        $this->requireAdmin();
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');
            $old = compact('class_code', 'class_name', 'major_code');

            $newClass = new ClassModel($this->db, $class_code, $class_name, $major_code);
            $errors = $newClass->validate();
            if ($major_code !== '' && !$this->majorModel->findById($major_code)) {
                $errors[] = "Ngành học được chọn không tồn tại.";
            }
            if (empty($errors) && $this->classModel->findById($class_code)) {
                $errors[] = "Mã lớp này đã tồn tại!";
            }
            if (empty($errors)) {
                if ($newClass->save(false)) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => "Đã thêm lớp $class_code."];
                    header("Location: index.php?action=classes");
                    exit();
                }
                $errors[] = "Thêm mới lớp học thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }
    public function edit($id = null) {
        $this->requireAdmin();
        $class = $id !== null ? $this->classModel->findById($id) : null;
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim($_POST['class_name'] ?? '');
            $class['major_code'] = trim($_POST['major_code'] ?? '');

            $editClass = new ClassModel($this->db, $class['class_code'], $class['class_name'], $class['major_code']);
            $errors = $editClass->validate();
            if ($class['major_code'] !== '' && !$this->majorModel->findById($class['major_code'])) {
                $errors[] = "Ngành học được chọn không tồn tại.";
            }
            if (empty($errors)) {
                if ($editClass->save(true)) {
                    $_SESSION['flash'] = ['type' => 'success', 'message' => "Đã cập nhật lớp {$class['class_code']}."];
                    header("Location: index.php?action=classes");
                    exit();
                }
                $errors[] = "Cập nhật lớp học thất bại!";
            }
        }
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }
    public function delete($id = null) {
        $this->requireAdmin();
        $class = $id !== null ? $this->classModel->findById($id) : null;
        if ($class) {
            $target = new ClassModel($this->db, $class['class_code']);
            $count = $target->countStudents();
            // CSDL đặt ON DELETE CASCADE: xóa lớp sẽ xóa luôn sinh viên, nên chặn lại
            if ($count > 0) {
                $_SESSION['flash'] = ['type' => 'danger', 'message' => "Không thể xóa lớp {$class['class_code']} vì còn $count sinh viên. Hãy chuyển hoặc xóa sinh viên trước."];
            } elseif ($target->delete()) {
                $_SESSION['flash'] = ['type' => 'success', 'message' => "Đã xóa lớp {$class['class_code']}."];
            }
        }
        header("Location: index.php?action=classes");
        exit();
    }
}
