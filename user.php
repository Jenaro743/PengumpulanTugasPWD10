<?php
require_once "../config/Database.php";

class User extends Database {

    public function login($username, $password) {
        $password = md5($password);

        $query = "SELECT * FROM users 
                  WHERE username='$username' 
                  AND password='$password'";

        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }
}
