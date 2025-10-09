<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
</head>
<body style="text-align: center;">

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

<div>
    <h1>Create new category </h1>
    <form action="../../config/category/new.php" method="post">

        <input style="padding: 5px;margin: 10px" type="text" name="name" placeholder="name"><br>

        <button style="padding: 5px;margin: 10px" type="submit">Submit</button>
    </form>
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


<?php

include "../../config/database.php";

if ($dbConnection && $dbConnection->connect_error == false) {
    $categories = $dbConnection->query("SELECT * FROM categories");
} else {
    die("Database connection failed");
}
?>

<table style="width: 50%; border: 1px solid; margin: 0 auto; text-align: center;">
    <thead style="background-color: #f2f2f2;">
    <tr>
        <th>ID</th>
        <th>Name</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($categories as $category) {
        echo "<tr style='border: 1px solid #ddd;'>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . $category['id'] . "</td>";
        echo "<td style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($category['name']) . "</td>";
        echo "</tr>";
    }
    ?>
    </tbody>
</table>

</body>
</html>