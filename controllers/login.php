<?php
session_start();

require_once __DIR__ . "/../models/User.php";

$email = "";
$password = "";
$error = "";
$cookie_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email)) {
        $error = "Please enter your email.";
    }
    else if (empty($password)) {
        $error = "Enter your password.";
    }
    else {

        $user = new User($conn);
        $row = $user->login($email, $password);

        if ($row) {

            if ($row["status"] == "active") {

                $_SESSION["user_id"] = $row["user_id"];
                $_SESSION["full_name"] = $row["full_name"];
                $_SESSION["role"] = $row["role"];

              
                setcookie("username", $row["full_name"], time() + 60, "/");

                if ($row["role"] == "admin") {
                    header("Location: dashboard.php");
                    exit();
                }
                else if ($row["role"] == "client") {
                    header("Location: client.php");
                    exit();
                }
                else if ($row["role"] == "lawyer") {
                    header("Location: lawyer.php");
                    exit();
                }
                else if ($row["role"] == "staff") {
                    header("Location: staff.php");
                    exit();
                }
                else {
                    $error = "Invalid user role.";
                }
            }
            else {
                $error = "Your account is not active.";
            }
        }
        else {
            $error = "Wrong email or password.";
        }
    }
}


if (isset($_COOKIE["username"])) {
    $cookie_message = "Welcome " . htmlspecialchars($_COOKIE["username"]);
}
else {
    $cookie_message = "";
}

require __DIR__ . "/../views/login.php";
?>
