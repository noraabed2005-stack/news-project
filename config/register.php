<?php
include "database.php";
session_start();

function validationData($data)
{
    $data = trim($data);
    $data = htmlspecialchars($data);

    return $data;
}

if ($dbConnection && $dbConnection->connect_error == false) {

    $name = validationData($_POST["name"]);
    $email = validationData($_POST["email"]);
    $password = password_hash(validationData($_POST["password"]), PASSWORD_BCRYPT);

    if (!empty($name) && !empty($email) && !empty($password)) {

        $result = $dbConnection->query(
            "INSERT INTO users(name , email , password)
                   VALUES ('$name' , '$email' , '$password')"
        );

        if ($result == true) {
            $_SESSION['success_message'] = "New account created successfully";
        } else {
            $_SESSION['error_message'] = "Create account failed $dbConnection->error";
        }

    } else {
        $_SESSION['error_message'] = "All inputs are required";
    }
} else {
    $_SESSION['error_message'] = "Database connection failed";
}

header("location:../pages/register.php");

