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

    $title = validationData($_POST["title"]);
    $description = validationData($_POST["description"]);
    $categoryId = validationData($_POST["category_id"]);
    $userId = validationData($_POST["user_id"]);
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];

    if (!empty($title) && !empty($description) && !empty($imageName) && !empty($categoryId) && !empty($userId)) {

        $folder = 'uploads/';

        if (!is_dir($folder)) {
            mkdir($folder);
        }

        $targetFile = $folder . time() . '_' . basename($imageName);
        move_uploaded_file($imageTmp, $targetFile);

        $result = $dbConnection->query("INSERT INTO posts(title,description,category_id,user_id,image) 
                VALUES ('$title','$description',$categoryId,$userId,'$targetFile')"
        );

        if ($result == true) {
            $_SESSION['success_message'] = "New post created successfully";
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