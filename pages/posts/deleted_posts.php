<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted posts</title>
</head>
<body style="text-align: center;justify-content: center">

<div style="margin-top: 20px;">
    <h1>Posts</h1>
    <div style="display: flex; justify-content: center; gap: 30px; align-items: center; margin-top: 20px;">
        <a href="../dashboard.html" style="text-decoration: none; color: #7878ea;">
            <h3>Dashboard</h3>
        </a>
        <a href="../categories/index.php" style="text-decoration: none; color: #7878ea;">
            <h3>Categories</h3>
        </a>
        <a href="../posts/index.php" style="text-decoration: none; color: #7878ea;">
            <h3>Posts</h3>
        </a>
        <a href="../posts/deleted_posts.php" style="text-decoration: none; color: #7878ea;">
            <h3>Deleted posts</h3>
        </a>
    </div>
</div>
<br>
<br>
<br>


<?php

include "../../config/database.php";

if ($dbConnection && $dbConnection->connect_error == false) {
    $posts = $dbConnection->query("SELECT * FROM posts WHERE deleted = 1 ORDER BY id DESC");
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
                <img width='70px' height='70px' src='" . '/news-project/config/posts/' . $post['image'] . "'>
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