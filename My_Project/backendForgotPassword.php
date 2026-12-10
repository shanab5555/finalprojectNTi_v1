<?php
session_start();
require_once './models/users.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST == "forgetBtn") {

    $email = trim($_POST['email']);

    if (empty($email)) {
        $_SESSION['ForgotError'] = "Email is required";
        header("Location:forgot-password.php");
        exit;
    }

    if (checkEmail($email)) {
        header("Location:forgot-password.php?Mess=Send code success ");
        exit;
    } else {
       header("Location:forgot-password.php?Mess=Not Found Email");
        exit;
    }
}