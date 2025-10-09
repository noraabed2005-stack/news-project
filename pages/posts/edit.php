<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit post</title>
</head>
<body style="text-align: center;justify-content: center">


<?php
include "../../config/database.php";

$id = (int)$_GET['id'];

$postResult = $dbConnection->query("SELECT * FROM posts WHERE id = $id");
$post = $postResult->fetch_assoc(); // Convert to associative array

$categories = $dbConnection->query("SELECT * FROM categories");
$users = $dbConnection->query("SELECT * FROM users");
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
        <h1>Edit post </h1>


        <form action="../../config/posts/update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">

            <input style="width: 300px;padding: 5px" type="text" id="title" name="title"
                   value="<?php echo htmlspecialchars($post['title']); ?>"
                   placeholder="Title"><br><br>

            <select style="width: 315px;padding: 5px" name="category_id" id="category_id">
                <option value="">Select Category</option>
                <?php
                foreach ($categories as $category) {
                    $selected = $category['id'] == $post['category_id'] ? 'selected' : '';
                    echo "<option  $selected value=" . $category['id'] . ">" . $category['name'] . "</option>";
                }
                ?>

            </select><br><br>

            <select style="width: 315px;padding: 5px" name="user_id" id="user_id">
                <option value="">Select User</option>
                <?php
                foreach ($users as $user) {
                    $selected = $user['id'] == $post['user_id'] ? 'selected' : '';
                    echo "<option $selected  value=" . $user['id'] . ">" . $user['name'] . "</option>";
                }
                ?>
            </select><br><br>

            <textarea placeholder="Description" style="width: 305px;padding: 5px" id="description"
                      name="description" rows="4"><?php echo htmlspecialchars($post['description']); ?></textarea><br><br>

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

</body>
</html>