<?php
require_once __DIR__ . '/../config/dpconnect.php';

function insert($category_id, $product_name, $description, $price, $imageName)
{

    try {

        $con = data();

        $query = "INSERT INTO products (category_id, product_name, `description`, price, img) VALUES (:category_id, :product_name, :description, :price, :img)";

        $stmt = $con->prepare($query);

        $result = $stmt->execute([
            ':category_id' => $category_id,
            ':product_name' => $product_name,
            ':description' => $description,
            ':price' => $price,
            ':img' => $imageName
        ]);
        
        if ($result && $stmt->rowCount() > 0) {

            return ["code" => 200, "success" => true, "mess" => "Add success", "data" => ''];
        } else {
            return ["code" => 404, "success" => false, "mess" => "Not Add", "data" => ""];
        }
    } catch (PDOException $error) {
        return ["code" => 424, "success" => false, "mess" => $error->getMessage(), "data" => ""];
    }
}
