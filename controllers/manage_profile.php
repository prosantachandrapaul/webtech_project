
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . "/../models/db.php";

$user_id = (int) $_SESSION["user_id"];

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["fullName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if ($fullName === "" || $email === "") {

        $message = "Full name and email are required.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } else {

        mysqli_begin_transaction($conn);

        try {

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE user
                 SET full_name = ?, email = ?, phone = ?
                 WHERE user_id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssi",
                $fullName,
                $email,
                $phone,
                $user_id
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE client
                 SET address = ?
                 WHERE user_id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "si",
                $address,
                $user_id
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);

            mysqli_commit($conn);

            $_SESSION["full_name"] = $fullName;

            $message = "Profile updated successfully.";
            $message_type = "success";

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            $message = "Could not update profile: " . $e->getMessage();
            $message_type = "error";
        }
    }
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        u.full_name,
        u.email,
        u.phone,
        c.address
     FROM user u
     LEFT JOIN client c
     ON u.user_id = c.user_id
     WHERE u.user_id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$profile = mysqli_fetch_assoc($result) ?: [];

mysqli_stmt_close($stmt);

require __DIR__ . "/../views/manage_profile.php";

?>
