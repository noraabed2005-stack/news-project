<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
</head>
<body style="text-align: center;">

<h1>Create new category </h1>
<form action="../../config/category/new.php" method="post">

    <input style="padding: 5px;margin: 10px" type="text" name="name" placeholder="name"><br>

    <button style="padding: 5px;margin: 10px" type="submit">Submit</button>
</form>
<br>
<br>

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