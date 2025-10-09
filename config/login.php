<?php
include "database.php";
session_start();

if ($dbConnection && $dbConnection->connect_error == false) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (!empty($email) && !empty($password)) {

        $SQL = "SELECT * FROM users WHERE email='$email'";

        $result = $dbConnection->query($SQL);

        if ($result->num_rows > 0) {

            $data = $result->fetch_assoc();

            if (password_verify($password, $data["password"])) {
                $_SESSION["auth_user"] = $data;
                header("location:../pages/dashboard.html");
                exit;
            } else {
                $_SESSION['success_message'] = "Email or password is incorrect";
            }
        } else {
            $_SESSION['error_message'] = "Email or password is incorrect";
        }
    } else {
        $_SESSION['error_message'] = "All inputs are required";
    }
} else {
    $_SESSION['error_message'] = "Database connection failed";
}

header("location:../pages/login.php");
?>