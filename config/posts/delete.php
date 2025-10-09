<?php
include "../database.php";
session_start();

if ($dbConnection && $dbConnection->connect_error == false) {

    $id = (int)$_GET['id'];
    $result = $dbConnection->query("SELECT * FROM posts WHERE id = $id");

    if ($result == true) {
        $dbConnection->query("UPDATE posts SET deleted = 1 WHERE id = $id");

        $_SESSION['success_message'] = "Post deleted successfully";
    } else {
        $_SESSION['success_message'] = "Delete post failed $dbConnection->error";
    }

} else {
    $_SESSION['success_message'] = "Database connection failed";
}

header("location:../../pages/posts/index.php");