<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts</title>
</head>
<body style="text-align: center;justify-content: center">


<?php

include "../../config/database.php";

if ($dbConnection && $dbConnection->connect_error == false) {


    $posts = $dbConnection->query("
        SELECT 
            posts.*,
            users.name AS user_name,
            categories.name AS category_name
        FROM posts
        LEFT JOIN users ON posts.user_id = users.id
        LEFT JOIN categories ON posts.category_id = categories.id
        WHERE posts.deleted = 0
        ORDER BY posts.id DESC
    ");

    $categories = $dbConnection->query("SELECT * FROM categories");
    $users = $dbConnection->query("SELECT * FROM users");
} else {
    die("Database connection failed");
}
?>


<div>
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
    <div style="400px">
        <h1>Create new post </h1>

        <form action="../../config/posts/new.php" method="POST" enctype="multipart/form-data">
            <input style="width: 300px;padding: 5px" type="text" id="title" name="title" placeholder="Title"><br><br>

            <select style="width: 315px;padding: 5px" name="category_id" id="category_id">
                <option value="">Select Category</option>
                <?php
                foreach ($categories as $category) {
                    echo "<option value=" . $category['id'] . ">" . $category['name'] . "</option>";
                }
                ?>
            </select><br><br>

            <select style="width: 315px;padding: 5px" name="user_id" id="user_id">
                <option value="">Select User</option>
                <?php
                foreach ($users as $user) {
                    echo "<option value=" . $user['id'] . ">" . $user['name'] . "</option>";
                }
                ?>
            </select><br><br>

            <textarea placeholder="Description" style="width: 305px;padding: 5px" id="description" name="description" rows="4"
                      ></textarea><br><br>

            <label style="margin-top: 20px" for="image">Image:</label><br>
            <input style="padding: 5px" type="file" id="image" name="image" accept="image/*"><br><br>

            <button style="padding: 5px" type="submit">Submit</button>
        </form>
        <br>

        <?php
            session_start();
            $errorMessage = $_SESSION["error_message"] ?? '';
            $successMessage = $_SESSION["success_message"] ?? '';
            unset($_SESSION["error_message"]);
            unset($_SESSION["success_message"]);
        ?>

        <?php
        if (!empty($errorMessage)) : ?>
            <h4 style="color:red;text-align:center;"><?php echo $errorMessage ?></h4>
        <?php endif; ?>

        <?php
        if (!empty($successMessage)) : ?>
            <h4 style="color:green;text-align:center;">
                <?php echo $successMessage; ?>
            </h4>
        <?php endif; ?>

    </div>
</div>

<table style="width: 50%; border: 1px solid; margin: 0 auto; text-align: center;">
    <thead style="background-color: #f2f2f2;">
    <tr>
        <th>ID</th>
        <th>image</th>
        <th>Title</th>
        <th>Category</th>
        <th>User</th>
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
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['user_name']) . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['category_name']) . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($post['description']) . "</td>";

        echo "<td style='padding: 10px; border: 1px solid #ddd;'>
                <a style='padding: 2px;' href='../../config/posts/delete.php?id=" . $post['id'] . "'>Delete</a>
                <a style='padding: 2px;' href='../../config/posts/edit.php?id=" . $post['id'] . "'>Edit</a>
            </td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>