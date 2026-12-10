<?php
require_once __DIR__ . '/../config/dpconnect.php';

function checkEmail($email)
{
    $con = data();

    $q = "SELECT `user_id` FROM `users` WHERE `email` = :email";

    $stmt = $con->prepare($q);

    $stmt->execute([
        ':email' => $email
    ]);

    return $stmt->fetch() !== false;
}
function insert($email , $password , $firstname , $lastname , $phone){

    try {

        $con = data();
        if (checkEmail($email)) {
           return [
            "code" => 409,
            "success" => false,
            "mess" => "Email already exists",
            "data" => ''
            ];
        }
        
        $q = "INSERT INTO `users`( `email`,`password`,`first_name`, `last_name`, `phone1`) VALUES (:Email,:pass,:firstname,:last_name,:phone)";
        $stml = $con->prepare($q);
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stml->execute([
            ':Email' => $email,
            ':pass' => $hashedPassword,
            ':firstname' => $firstname,
            ':last_name' => $lastname,
            ':phone' => $phone
        ]);
        if ($stml->rowCount() > 0) {
    
            return ["code" => 200, "success" => true, "mess" => "Add success", "data" => ''];
        } else {
            return ["code" => 404, "success" => false, "mess" => "Not Add", "data" => ""];
        }
    } catch (PDOException $error) {
        return ["code" => 424, "success" => false, "mess" => $error->getMessage(), "data" => ""];
    }

}
header("location:../index.php");