<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
</head>
<body style="text-align: center;justify-content: center">


<div>
    <div style="width: 200px;margin-top: 20px">

        <h1>Posts</h1>

        <a style="margin: 20px" href="../dashboard.html">
            <h3 style="display: inline; margin: 20px;">Dashboard</h3>
        </a>

        <br>
        <br>
        <a style="margin: 20px" href="../categories/index.php">
            <h3 style="display: inline; margin: 20px;">Categories</h3>
        </a>
        <br>
        <br>

        <a style="margin: 20px" href="../posts/index.php">
            <h3 style="display: inline; margin: 20px;">Posts</h3>
        </a>

        <br>
        <br>

        <a style="margin: 20px" href="../posts/deleted_posts.php">
            <h3 style="display: inline; margin: 20px;">Deleted posts</h3>
        </a>
    </div>

    <div>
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

    </div>
</div>


<?php

include "../../config/database.php";

if ($dbConnection && $dbConnection->connect_error == false) {
    $posts = $dbConnection->query("SELECT * FROM posts WHERE deleted = 0 ORDER BY id DESC");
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
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($posts as $post) {
        echo "<tr style='border: 1px solid #ddd;'>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $post['id'] . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>
                <img width='70px' height='70px' src='" . '/news-project/config/posts/' . $post['image'] . "'>
        </td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['title']) . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['description']) . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>
                <a href='../../config/posts/delete.php?id=" . $post['id'] . "'>Delete</a>
            </td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>