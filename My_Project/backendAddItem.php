
<?php

session_start();

require_once './models/catogray.php';

if ($_SERVER['REQUEST_METHOD'] != "POST" || !isset($_POST['add_item'])) {
    header("location: admin.php");
    die;
}

foreach ($_POST as $key => $val) {
    $$key = stripslashes(trim($val));
}

$errors = [];

if (empty($product_name)) {
    $errors[] = "Product name is required";
}

if (empty($category_id)) {
    $errors[] = "Please select a category";
}

if (empty($description)) {
    $errors[] = "Description is required";
}

if (!is_numeric($price) || $price <= 0) {
    $errors[] = "Invalid price";
}

if (!isset($_FILES['img']) || $_FILES['img']['error'] != 0) {
    $errors[] = "Please upload an image";
}

if (!empty($errors)) {
    $_SESSION['Error'] = $errors;
    header("location: admin.php");
    die;
}

$file = $_FILES['img'];

if ($file['size'] > 2 * 1024 * 1024) {
    $_SESSION['Error'] = ["Image must be less than 2MB"];
    header("location: admin.php");
    die;
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

if (!isset($allowed[$mime])) {
    $_SESSION['Error'] = ["Invalid image format"];
    header("location: admin.php");
    die;
}

$folder = './images/products/';

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$imageName = uniqid('product_', true) . '.' . $allowed[$mime];
$imagePath = $folder . $imageName;

if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
    $_SESSION['Error'] = ["Image upload failed"];
    header("location: admin.php");
    die;
}

$result = insert(
    $category_id,
    $product_name,
    $description,
    $price,
    $imageName
);

if ($result['success']) {
    $_SESSION['Success'] = $result['mess'];
} else {
    unlink($imagePath);
    $_SESSION['Error'] = [$result['mess']];
}

header("location: admin.php");
die;
