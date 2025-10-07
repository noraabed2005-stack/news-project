<?php
include "database.php";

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
            echo "<h4 style='color:green;text-align:center;'>New account created successfully</h4>";
        } else {
            echo "<h4 style='color:red;text-align:center;'>Create account failed $dbConnection->error</h4>";
        }

    } else {
        echo "<h4 style='color:red;text-align:center;'>All inputs are required</h4>";
    }
} else {
    echo "<h4 style='color:red;text-align:center;'>Database connection failed</h4>";
}
