<?php
class HomeController {
    public function index() {
        $userModel = new User();
        $users = $userModel->getAllUsers();   // fetch users from db_clinic.users
        include APP_ROOT . "/views/home/index.php";
    }
}
