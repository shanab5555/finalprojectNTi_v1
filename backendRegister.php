<?php
require_once './models/insert.php';
session_start();
if (!isset($_POST['register'])) {
    header("location:register.php");
    die;
};
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['register'])) {

    foreach ($_POST as $key => $val) {

        $$key = stripslashes(htmlspecialchars(trim($val)));
    }

    $errors = [];

    if (empty($email)) {
        $errors["emailError"] =  "<div class='edito'>email is required</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["emailError"] =  "<div class='edito'>email is incorrect</div>";
    }

    if (empty($firstname)) {
        $errors["firstname"] =  "<div class='edito'>first name is required</div>";
    } elseif (strlen(trim($firstname)) < 3) {
        $errors["firstname"] =  "<div class='edito'>first name is < 3 </div>";
    }

    if (empty($lastname)) {
        $errors["lastname"] =  "<div class='edito' >last name is required</div>";
    } elseif (strlen(trim($lastname)) < 3) {
        $errors["lastname"] =  "<div class='edito' >last name is < 3 </div>";
    }

    if (empty($password)) {
        $errors["pass"] =  "<div class='edito'>password is required</div>";
    } elseif (strlen($password) < 6) {
        $errors["pass"] =  "<div class='edito'>password is less than 6</div>";
    }

    if (empty($confirmPassword)) {
        $errors["pass2"] = "<div class='edito'>Confirm password is required</div>";
    } elseif ($password != $confirmPassword) {
        $errors["pass2"] = "<div class='edito'>Password not match</div>";
    }

    if (empty($phone)) {
        $errors["phone"] =  "<div class='edito'>phone is required</div>";
    } elseif (!preg_match('/^[0-9+ ()-]{7,20}$/', $phone)) {
        $errors["phone"] =  "<div class='edito'>phone is Num only</div>";
    }

    if (!isset($terms)) {
        $errors["terms"] =  "<div class='edito'>click on checked</div>";
    }

    if (empty($errors)) {

        $result = insert($email, $password, $firstname, $lastname, $phone);
        if (!$result['success']) {
            $_SESSION['Error']['emailError'] = "<div class='edito'>".$result['mess']."</div>";
            header("Location: register.php");
            exit;
        }
        header("location:login.php?mess= complete Creat Account");
        exit;
    } else {

        $_SESSION["Error"] = $errors;
        header("location:register.php");
        exit;
    }
} else {

    header("location:register.php");
    die;
};

