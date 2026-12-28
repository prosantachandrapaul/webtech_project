<?php
require_once __DIR__ . "/../models/user.php";
$name = "";
$email = "";
$error = "";
$success="";
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST["regName"];
    $email = $_POST["regEmail"];
    $password = $_POST["regPassword"];
    $confirm = $_POST["regConfirm"];
    $role = $_POST["regRole"];
    if (empty($name))
    {
        $error = "Please enter your full name.";
    }
    else if (empty($email))
    {
        $error = "Please enter your email.";
    }
    else if (empty($password))
    {
        $error = "Please enter your password.";
    }
    else if (strlen($password) < 6)
    {
        $error = "Password must be at least 6 characters.";
    }
    else if ($password != $confirm)
    {
        $error = "Passwords do not match.";
    }
    else if (empty($role))
    {
        $error = "Please select a role.";
    }
    else
    {
        $email = mysqli_real_escape_string($conn, $email);
        $name = mysqli_real_escape_string($conn, $name);
        $check = "SELECT * FROM user WHERE email='$email'";
        $result = mysqli_query($conn, $check);
        if (mysqli_num_rows($result) > 0)
        {
            $error = "This email is already registered.";
        }
        else
        {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $status = "active";
            if ($role == "admin")
            {
                $status = "pending";
            }
            $sql = "INSERT INTO user
            (full_name, email, password_hash, role, status)
            VALUES
            ('$name', '$email', '$password_hash', '$role', '$status')";
            if (mysqli_query($conn, $sql))
            {
                $user_id = mysqli_insert_id($conn);
                if ($role == "client")
                {
                    $profile = "INSERT INTO client (user_id)
                    VALUES ('$user_id')";
                    mysqli_query($conn, $profile);
                }
                else if ($role == "lawyer")
                {
                    $profile = "INSERT INTO lawyers
                    (user_id, verification_status)
                    VALUES ('$user_id', 'pending')";
                    mysqli_query($conn, $profile);
                }
                else if ($role == "staff")
                {
                    $profile = "INSERT INTO staff (user_id)
                    VALUES ('$user_id')";
                    mysqli_query($conn, $profile);
                }
                $success="Registration Successful!";
            }
            else
            {
                $error = "Registration failed.";
            }
        }
    }
}
require __DIR__ . "/../views/register.php";
?>