<?php
session_start();
require_once "../classes/User.php";

$user = new User();

$username = $_POST['username'];
$password = $_POST['password'];

$data = $user->login($username, $password);

if ($data) {
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    if ($data['level'] == 0) {
        header("Location: ../admin.php"); // Halaman A
    } else {
        header("Location: ../user.php");  // Halaman B
    }
} else {
    echo "Login gagal!";
}
