<?php
class UserController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function registerUser($username, $password) {
    }

    public function loginUser($username, $password) {
    }

    public function logoutUser() {
    }
}
?>