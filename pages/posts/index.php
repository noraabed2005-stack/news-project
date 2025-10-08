<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
</head>
<body style="text-align: center;justify-content: center">

<h1>Create new post </h1>


<form action="../../config/posts/new.php" method="POST" enctype="multipart/form-data">
    <label for="title">Title:</label><br>
    <input style="width: 300px;padding: 5px" type="text" id="title" name="title" required><br><br>

    <label for="description">Description:</label><br>
    <textarea style="width: 300px;padding: 5px" id="description" name="description" rows="4"
              required></textarea><br><br>

    <label style="margin-top: 20px" for="image">Image:</label><br>
    <input style="padding: 5px" type="file" id="image" name="image" accept="image/*"><br><br>

    <button style="padding: 5px" type="submit">Submit</button>
</form>
<br>
<br>

<?php

include "../../config/database.php";

if ($dbConnection && $dbConnection->connect_error == false) {
    $posts = $dbConnection->query("SELECT * FROM posts");
} else {
    die("Database connection failed");
}
?>

<table style="width: 50%; border: 1px solid; margin: 0 auto; text-align: center;">
    <thead style="background-color: #f2f2f2;">
    <tr>
        <th>ID</th>
        <th>image</th>
        <th>Title</th>
        <th>Description</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($posts as $post) {
        echo "<tr style='border: 1px solid #ddd;'>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $post['id'] . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>
                <img width='70px' height='70px' src='" . '/news-project/config/posts/'.$post['image'] . "'>
        </td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['title']) . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['description']) . "</td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>