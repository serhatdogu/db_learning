<?php
class UserController {
    public function index() {
        $userModel = new User();
        $users = $userModel->getAllUsers();
        include APP_ROOT . "/views/users/index.php";
    }

    // Add user
    public function create() {
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        if ($name && $email) {
            $userModel = new User();
            $userModel->addUser($name, $email);
        }
        header("Location: /home");
        exit;
    }

    // Edit user
    public function edit() {
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        if ($id && $name && $email) {
            $userModel = new User();
            $userModel->updateUser($id, $name, $email);
        }
        header("Location: /home");
        exit;
    }

    // Delete user
    public function delete() {
        $id = $_POST['id'] ?? null;
        if ($id) {
            $userModel = new User();
            $userModel->deleteUser($id);
        }
        header("Location: /home");
        exit;
    }
}
