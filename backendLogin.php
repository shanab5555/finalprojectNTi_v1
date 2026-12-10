<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] != "POST" || !isset($_POST['loginbtn'])) {
    header("Location: login.php");
    exit;
}

require_once './models/users.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$error = [];

if (empty($email)) {
    $error['emailLogin'] = "<div class='edito'>Email is required</div>";
}

if (empty($password)) {
    $error['passLogin'] = "<div class='edito'>Password is required</div>";
}

if (!empty($error)) {
    $_SESSION['ErrorLogin'] = $error;
    header("Location:login.php");
    exit;
}

$result = usersLogin($email);

if ($result['success']) {

    $user = $result['data'];

    if (password_verify($password, $user->password)) {

        session_regenerate_id(true);

        $_SESSION['id'] = $user->user_id;
        $_SESSION['role'] = $user->role;

        if ($user->role == 'admin') {
            header("Location:admin.php");
        } else {
            header("Location:index.php?Mess=Login Success");
        }

        exit;
    } else {
        header("Location:login.php?Mess=Wrong Password");
        exit;
    }
} else {
    header("Location:login.php?Mess=Email Not Found");
    exit;
}
