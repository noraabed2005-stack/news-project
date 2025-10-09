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

    $name = validationData($_POST["name"]);

    if (!empty($name)) {

        $result = $dbConnection->query(
            "INSERT INTO categories(name) VALUES ('$name')"
        );

        if ($result == true) {
            $_SESSION['success_message'] = "New category created successfully";
        } else {
            $_SESSION['error_message'] = "Create category failed $dbConnection->error";
        }

    } else {
        $_SESSION['error_message'] = "The name filed required";
    }
} else {
    $_SESSION['error_message'] = "Database connection failed";
}

header("location:../../pages/categories/index.php");
