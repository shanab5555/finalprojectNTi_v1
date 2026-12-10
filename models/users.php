<?php
require_once __DIR__.'/../config/dpconnect.php';


function usersLogin($email) {
    try {
        $con = data();

        $q = "SELECT `user_id`, `email`, `password`, `role`
              FROM users
              WHERE `email` = :email";

        $stml = $con->prepare($q);

        $stml->execute([
            ":email" => $email
        ]);

        $Alldata = $stml->fetch(PDO::FETCH_OBJ);

        if ($Alldata) {
            return [
                "code" => 200,
                "success" => true,
                "mess" => "Login success",
                "data" => $Alldata
            ];
        } else {
            return [
                "code" => 404,
                "success" => false,
                "mess" => "Email not found",
                "data" => ""
            ];
        }

    } catch (PDOException $error) {
        return [
            "code" => 424,
            "success" => false,
            "mess" => $error->getMessage(),
            "data" => ""
        ];
    }
}



header("location:../index.php");