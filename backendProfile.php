
<?php

session_start();

require_once './models/Update.php';
require_once './models/information.php';

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['profile_edit'])) {

    foreach ($_POST as $key => $val) {
        $$key = stripslashes(trim($val));
    }

    $errors = [];

    if (empty($email)) {
        $errors["emailError"] = "<div class='edito'>email is required</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["emailError"] = "<div class='edito'>email is incorrect</div>";
    }

    if (empty($firstName)) {
        $errors["firstname"] = "<div class='edito'>first name is required</div>";
    } elseif (strlen(trim($firstName)) < 3) {
        $errors["firstname"] = "<div class='edito'>first name must be at least 3 characters</div>";
    }

    if (empty($lastName)) {
        $errors["lastname"] = "<div class='edito'>last name is required</div>";
    } elseif (strlen(trim($lastName)) < 3) {
        $errors["lastname"] = "<div class='edito'>last name must be at least 3 characters</div>";
    }

    if (empty($phone)) {
        $errors["phone"] = "<div class='edito'>phone is required</div>";
    } elseif (!preg_match('/^[0-9+ ()-]{7,20}$/', $phone)) {
        $errors["phone"] = "<div class='edito'>phone number is invalid</div>";
    }

    if (empty($address)) {
        $errors["address"] = "<div class='edito'>address is required</div>";
    }

    $file = $_FILES['avatar'] ?? null;

    $userResult = users($_SESSION['id']);

    if (!$userResult['success']) {
        $errors['img'] = "User not found";
    } else {

        $newname = $userResult['data']->img_profile;

        if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors['img'] = "Image upload error";
            } else {

                $filesizemb = $file['size'] / (1024 * 1024);

                if ($filesizemb > 2) {
                    $errors['img'] = "Image size must be less than 2 MB";
                }

                $availableext = ['png', 'jpg', 'jpeg', 'gif'];

                $arr = explode('.', $file['name']);
                $imgext = strtolower(end($arr));

                if (!in_array($imgext, $availableext)) {
                    $errors['img'] = "Available extensions are (png,jpg,jpeg,gif)";
                }

                if (empty($errors)) {

                    $newname = 'images/' . time() . '.' . $imgext;

                    if (!move_uploaded_file(
                        $file['tmp_name'],
                        __DIR__ . '/' . $newname
                    )) {
                        $errors['img'] = "Image upload failed";
                    }
                }
            }
        }
    }

    if (empty($errors)) {

        $result = UPDATE(
            $_SESSION['id'],
            $email,
            $firstName,
            $lastName,
            $phone,
            $address,
            $newname
        );

        if (!$result['success']) {
            $errors['Errorsss'] = "<div class='edito'>" . $result['mess'] . "</div>";
        } else {
            header("Location:my-profile.php");
            exit;
        }
    }

    if (!empty($errors)) {
        $_SESSION['Error'] = $errors;
        header("Location:my-profile.php");
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['Btnpass'])) {

    $oldPassword = $_POST['oldPassword'] ?? '';
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    $errors = [];

    $result = users($_SESSION['id']);

    if (!$result['success']) {

        $errors['oldPassword'] = "<div class='edito'>User not found</div>";

    } else {

        $user = $result['data'];

        if (empty($oldPassword)) {
            $errors['oldPassword'] = "<div class='edito'>Current password is required</div>";
        } elseif (!password_verify($oldPassword, $user->password)) {
            $errors['oldPassword'] = "<div class='edito'>Current password is incorrect</div>";
        }

        if (empty($newPassword)) {
            $errors['newPassword'] = "<div class='edito'>New password is required</div>";
        } elseif (strlen($newPassword) < 8) {
            $errors['newPassword'] = "<div class='edito'>Password must be at least 8 characters</div>";
        }

        if (empty($confirmPassword)) {
            $errors['confirmPassword'] = "<div class='edito'>Please confirm your password</div>";
        } elseif ($newPassword !== $confirmPassword) {
            $errors['confirmPassword'] = "<div class='edito'>Passwords do not match</div>";
        }
    }

    if (!empty($errors)) {
        $_SESSION['PasswordErrors'] = $errors;
        header("Location:my-profile.php");
        exit;
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $result = updatePassword($_SESSION['id'], $hashedPassword);

    if ($result['success']) {
        $_SESSION['PasswordSuccess']["errorpass"] = "<div class='editoSucs'>Password changed successfully</div>";
    } else {
        $_SESSION['PasswordSuccess']['errorpass'] = "<div class='editoSucs'>Something went wrong</div>";
    }

    header("Location:my-profile.php");
    exit;
}
