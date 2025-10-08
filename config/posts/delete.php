<?php
include "../database.php";

function validationData($data)
{
    $data = trim($data);
    $data = htmlspecialchars($data);

    return $data;
}

if ($dbConnection && $dbConnection->connect_error == false) {

    $id = (int)$_GET['id'];
    $result = $dbConnection->query("SELECT image FROM posts WHERE id = $id");

    if ($result == true) {
        $dbConnection->query("UPDATE posts SET deleted = 1 WHERE id = $id");

        echo "<h4 style='color:green;text-align:center;'>
                Post deleted successfully
                <a href='../../pages/posts/index.php'>Posts</a>
            </h4>";
    } else {
        echo "<h4 style='color:red;text-align:center;'>Delete post failed $dbConnection->error</h4>";
    }

} else {
    echo "<h4 style='color:red;text-align:center;'>Database connection failed</h4>";
}
