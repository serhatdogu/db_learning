<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllUsers() {
        return $this->db->query("SELECT * FROM users")->fetchAll();
    }

    public function addUser($name, $email) {
        $this->db->query("INSERT INTO users (name, email) VALUES (?, ?)", [$name, $email]);
    }

    public function updateUser($id, $name, $email) {
        $this->db->query("UPDATE users SET name = ?, email = ? WHERE id = ?", [$name, $email, $id]);
    }

    public function deleteUser($id) {
        $this->db->query("DELETE FROM users WHERE id = ?", [$id]);
    }
}
