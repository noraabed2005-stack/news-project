<?php
include "../database.php";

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
            echo "
                <h4 style='color:green;text-align:center;'>
                New category created successfully
                <a href='../../pages/categories/index.php'>Categories</a>
                </h4>
                ";
        } else {
            echo "<h4 style='color:red;text-align:center;'>Create category failed $dbConnection->error</h4>";
        }

    } else {
        echo "<h4 style='color:red;text-align:center;'>Then name filed required</h4>";
    }
} else {
    echo "<h4 style='color:red;text-align:center;'>Database connection failed</h4>";
}
