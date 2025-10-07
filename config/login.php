<?php
session_start();
include "database.php";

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
                echo "<h4 style='color:red;text-align:center;'>Email or password is incorrect</h4>";
            }
        } else {
            echo "<h4 style='color:red;text-align:center;'>Email or password is incorrect</h4>";
        }
    } else {
        echo "<h4 style='color:red;text-align:center;'>All inputs are required</h4>";
    }
} else {
    echo "<h4 style='color:red;text-align:center;'>Database connection failed</h4>";
}
?>