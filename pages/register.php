<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body style="text-align: center;">
<div>
    <div style="margin-top: 20px;">
        <div style="display: flex; justify-content: center; gap: 30px; align-items: center; margin-top: 20px;">
            <a href="login.php" style="text-decoration: none; color: #7878ea;">
                <h3>Login</h3>
            </a>
        </div>
    </div>
    <div>

        <form action="../config/register.php" method="post">
            <h1>Register </h1>

            <input style="width: 300px;padding: 5px;margin: 10px" type="text" name="name" placeholder="Full name"><br>
            <input style="width: 300px;padding: 5px;margin: 10px" type="email" name="email" placeholder="Email address"><br>
            <input style="width: 300px;padding: 5px;margin: 10px" type="password" name="password" placeholder="password"><br>

            <button style="width: 310px;padding: 5px;margin: 10px" type="submit">Register</button>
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
                <a href="login.php">Login</a>
            </h4>
        <?php endif; ?>
    </div>
</div>
</body>
</html>