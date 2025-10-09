<?php
include "../database.php";
session_start();

if ($dbConnection && $dbConnection->connect_error == false) {

    $id = (int)$_GET['id'];

    $post = $dbConnection->query("SELECT * FROM posts WHERE id = $id");

    if ($post->num_rows > 0) {
        header("Location: ../../pages/posts/edit.php?id=$id");
    } else {
        $_SESSION['error_message'] = "Post not found.";
        header("Location: ../../pages/posts/index.php");
        exit;
    }
}
