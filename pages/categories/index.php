<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
</head>
<body style="text-align: center;">


<div style="width: 200px;margin-top: 20px">

    <h1>Categories</h1>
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
    <h1>Create new category </h1>
    <form action="../../config/category/new.php" method="post">

        <input style="padding: 5px;margin: 10px" type="text" name="name" placeholder="name"><br>

        <button style="padding: 5px;margin: 10px" type="submit">Submit</button>
    </form>
    <br>
    <br>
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