<?php

require_once __DIR__ . '/../config/dpconnect.php';

function UPDATE($ID, $email, $firstname, $lastname, $phone, $address, $img)
{
    try {

        $con = data();

        $q = "SELECT `user_id` FROM `users`
              WHERE `email` = :email AND `user_id` != :id";

        $stmt = $con->prepare($q);

        $stmt->execute([
            ':email' => $email,
            ':id' => $ID
        ]);

        if ($stmt->fetch()) {
            return [
                "code" => 409,
                "success" => false,
                "mess" => "Email already exists",
                "data" => ''
            ];
        }

        $q = "UPDATE `users` SET
              `email` = :email,
              `first_name` = :first_name,
              `last_name` = :last_name,
              `phone1` = :phone1,
              `Address` = :address,
              `img_profile` = :img_profile
              WHERE `user_id` = :id";

        $stml = $con->prepare($q);

        $stml->execute([
            ':email' => $email,
            ':first_name' => $firstname,
            ':last_name' => $lastname,
            ':phone1' => $phone,
            ':address' => $address,
            ':img_profile' => $img,
            ':id' => $ID
        ]);

        return [
            "code" => 200,
            "success" => true,
            "mess" => "Update success",
            "data" => ''
        ];

    } catch (PDOException $error) {

        return [
            "code" => 424,
            "success" => false,
            "mess" => $error->getMessage(),
            "data" => ''
        ];

    }
}


function updatePassword($id, $password) {

    try {

        $con = data();

        $q = "UPDATE users SET `password` = :passwordchange WHERE user_id = :id";

        $stmt = $con->prepare($q);

        $stmt->execute([
            ':passwordchange' => $password,
            ':id' => $id
        ]);

        return ['success' => true];

    } catch (PDOException $e) {

        return [
            'success' => false,
            'mess' => $e->getMessage()
        ];
    }
}
