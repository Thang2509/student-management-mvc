<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;
    public function __construct(DataBase $db, $class_code = null, $class_name = '', $major_code = '') {
        $this->db = $db;
        $this->class_code = $class_code;
        $this->class_name = $class_name;
        $this->major_code = $major_code;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.class_code, c.class_name, c.major_code, m.major_name,
                       COUNT(s.student_id) AS student_count
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                LEFT JOIN students s ON s.class_code = c.class_code
                GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }
    /* Đếm số sinh viên đang thuộc lớp (dùng để chặn xóa lớp còn sinh viên) */
    public function countStudents() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->bindValue(':code', $this->class_code, PDO::PARAM_STR);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
    /* Kiểm tra dữ liệu hợp lệ, trả về mảng thông báo lỗi (rỗng nếu hợp lệ) */
    public function validate() {
        $errors = [];
        if ($this->class_code === null || $this->class_code === '') {
            $errors[] = "Mã lớp không được để trống.";
        } elseif (!preg_match('/^[A-Z0-9]{3,15}$/', $this->class_code)) {
            $errors[] = "Mã lớp chỉ gồm chữ in hoa và số, dài từ 3 đến 15 ký tự (ví dụ: DA23TTA).";
        }
        if ($this->class_name === '') {
            $errors[] = "Tên lớp không được để trống.";
        } elseif (mb_strlen($this->class_name) > 100) {
            $errors[] = "Tên lớp không được vượt quá 100 ký tự.";
        }
        if ($this->major_code === '') {
            $errors[] = "Vui lòng chọn ngành học.";
        }
        return $errors;
    }
    public function save($is_update = false) {
        $pdo = $this->db->getConnection();
        if ($is_update) {
            $sql = "UPDATE classes SET class_name = :class_name, major_code = :major_code WHERE class_code = :code";
        } else {
            $sql = "INSERT INTO classes (class_code, class_name, major_code) VALUES (:code, :class_name, :major_code)";
        }
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':code', $this->class_code, PDO::PARAM_STR);
        $stmt->bindValue(':class_name', $this->class_name, PDO::PARAM_STR);
        $stmt->bindValue(':major_code', $this->major_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
    public function delete() {
        if (!$this->class_code) return false;
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        $stmt->bindValue(':code', $this->class_code, PDO::PARAM_STR);
        return $stmt->execute();
    }
}
