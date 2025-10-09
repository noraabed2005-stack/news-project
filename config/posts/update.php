<?php
include "../database.php";
session_start();

function validationData($data)
{
    $data = trim($data);
    $data = htmlspecialchars($data);

    return $data;
}

if ($dbConnection && $dbConnection->connect_error == false) {
    $id = (int)$_POST['id'];

    $title = validationData($_POST["title"]);
    $description = validationData($_POST["description"]);
    $categoryId = validationData($_POST["category_id"]);
    $userId = validationData($_POST["user_id"]);

    if (!empty($title) && !empty($description) && !empty($categoryId) && !empty($userId)) {

        $targetFile = "";

        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name'];
            $imageTmp = $_FILES['image']['tmp_name'];
            $folder = 'uploads/';

            if (!is_dir($folder)) {
                mkdir($folder);
            }

            $targetFile = $folder . time() . '_' . basename($imageName);
            move_uploaded_file($imageTmp, $targetFile);
        }

        $result = $dbConnection->query("UPDATE posts SET 
                 title='$title',
                 description='$description',
                 image='$targetFile',
                 category_id='$categoryId',
                 user_id='$userId'
             WHERE id=$id");

        if ($result == true) {
            $_SESSION['success_message'] = "Post updated successfully";
        } else {
            $_SESSION['error_message'] = "Create post failed $dbConnection->error";
        }

    } else {
        $_SESSION['error_message'] = "The All inputs required";
    }
} else {
    $_SESSION['error_message'] = "Database connection failed";
}

header("location:../../pages/posts/index.php");
?>