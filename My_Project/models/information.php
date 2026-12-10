<?php
require_once __DIR__ . '/../config/dpconnect.php';

function users($ID)
{
    try {
        $con = data();
        $q = "SELECT * FROM users WHERE `user_id` = :ID";
        $stml = $con->prepare($q);
        $stml->execute([

            ":ID" => $ID

        ]);
        $Alldata = $stml->fetch(PDO::FETCH_OBJ);
        if ($stml->rowCount() > 0) {
            return ["code" => 200, "success" => true, "mess" => "Add success", "data" => $Alldata];
        } else {
            return ["code" => 404, "success" => false, "mess" => "Not Add", "data" => ""];
        }
    } catch (PDOException $error) {
        return ["code" => 424, "success" => false, "mess" => $error->getMessage(), "data" => ""];
    }
}
