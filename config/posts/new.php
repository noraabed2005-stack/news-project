<?php
include "../database.php";

function validationData($data)
{
    $data = trim($data);
    $data = htmlspecialchars($data);

    return $data;
}

if ($dbConnection && $dbConnection->connect_error == false) {

    $title = validationData($_POST["title"]);
    $description = validationData($_POST["description"]);
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];

    if (!empty($title) && !empty($description) && !empty($imageName)) {

        $folder = 'uploads/';

        if (!is_dir($folder)) {
            mkdir($folder);
        }

        $targetFile = $folder . time() . '_' . basename($imageName);
        move_uploaded_file($imageTmp, $targetFile);

        $result = $dbConnection->query(
            "INSERT INTO posts(title,description,image) VALUES ('$title','$description','$targetFile')"
        );

        if ($result == true) {
            echo "
                <h4 style='color:green;text-align:center;'>
                New post created successfully
                <a href='../../pages/posts/index.php'>Posts</a>
                </h4>
                ";
        } else {
            echo "<h4 style='color:red;text-align:center;'>Create post failed $dbConnection->error</h4>";
        }

    } else {
        echo "<h4 style='color:red;text-align:center;'>The All inputs required</h4>";
    }
} else {
    echo "<h4 style='color:red;text-align:center;'>Database connection failed</h4>";
}
