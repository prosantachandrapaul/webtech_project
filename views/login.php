<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style10.css">
</head>

<body>

    <h1 align="center">
        Lawyer Hiring & Legal Case Tracking System
    </h1>

    <fieldset>
        <legend><b>Login</b></legend>

        <form method="post" align="center">

            Email
            <input type="text" name="email"
            value="<?php echo htmlspecialchars($email); ?>">

            <br><br>

            Password
            <input type="password" name="password">

            <br><br>

            <input type="submit" value="Login">

            <a href="register.php">
                <input type="button" value="Registration">
            </a>

            <br><br>

            <span style="color:red;">
                <?php echo $error; ?>
            </span>

            <br><br>

            <span style="color:green;">
                <?php echo $cookie_message; ?>
            </span>

        </form>
    </fieldset>

    <p align="center">
        Copyright &copy; <?php echo date("Y"); ?>
        Lawyer Management System. All Rights Reserved.
    </p>

</body>
</html>

