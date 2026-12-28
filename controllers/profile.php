
<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'lawyer') {
    header('Location: login.php');
    exit();
}
require_once __DIR__ . '/../models/db.php';
$userId = (int)$_SESSION['user_id'];
$message = '';
$s = mysqli_prepare($conn, '
    SELECT l.lawyer_id, l.experince_years, l.bio,
           l.bar_licence_no, u.full_name
    FROM lawyers l
    JOIN user u ON u.user_id = l.user_id
    WHERE l.user_id = ?
');
if (!$s) {
    die("Prepare Error: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($s, 'i', $userId);
mysqli_stmt_execute($s);
$lawyer = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$lawyer) {
    die('Lawyer profile not found.');
}
$lawyerId = (int)$lawyer['lawyer_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['profName'] ?? '');
    $experience = (int)($_POST['experience'] ?? 0);
    $bio = trim($_POST['bio'] ?? '');
    $barId = trim($_POST['barId'] ?? '');
    $specializationId = (int)($_POST['expertise'] ?? 0);
    if ($name === '') {
        $message = 'Name is required.';
    }
     else {
        mysqli_begin_transaction($conn);
        $u = mysqli_prepare($conn,
        'UPDATE user SET full_name = ? WHERE user_id = ?'
        );
        $l = mysqli_prepare($conn,
        'UPDATE lawyers SET experince_years = ?, bio = ?,
             bar_licence_no = ? WHERE lawyer_id = ?'
        );
        $d = mysqli_prepare($conn,
        'DELETE FROM lawyer_specializations WHERE lawyer_id = ?'
        );
        if (!$u || !$l || !$d) {
            mysqli_rollback($conn);
            die("Prepare Error: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($u, 'si', $name, $userId);
        mysqli_stmt_bind_param(
        $l, 'issi',
        $experience, $bio, $barId, $lawyerId
        );
        mysqli_stmt_bind_param($d, 'i', $lawyerId);
        $ok = mysqli_stmt_execute($u) &&
        mysqli_stmt_execute($l) &&
        mysqli_stmt_execute($d);
        if ($ok && $specializationId > 0) {
            $i = mysqli_prepare($conn, '
                INSERT INTO lawyer_specializations
                (lawyer_id, specialization_id)
                SELECT ?, specialization_id
                FROM specializations
                WHERE specialization_id = ?
            ');
            if (!$i) {
                $ok = false;
            }
             else {
                mysqli_stmt_bind_param(
                $i, 'ii',
                $lawyerId, $specializationId
                );
                $ok = mysqli_stmt_execute($i) &&
                mysqli_stmt_affected_rows($i) > 0;
            }
        }
        if ($ok) {
            mysqli_commit($conn);
            $_SESSION['full_name'] = $name;
            $message = 'Profile updated successfully.';
        }
         else {
            mysqli_rollback($conn);
            $message = 'Profile update failed. ' .
            mysqli_error($conn);
        }
    }
}
$s = mysqli_prepare($conn, '
    SELECT l.experince_years, l.bio,
           l.bar_licence_no, u.full_name
    FROM lawyers l
    JOIN user u ON u.user_id = l.user_id
    WHERE l.user_id = ?
');
mysqli_stmt_bind_param($s, 'i', $userId);
mysqli_stmt_execute($s);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$data) {
    die('Unable to load profile information.');
}
$name = $data['full_name'];
$experience = $data['experince_years'];
$bio = $data['bio'];
$barId = $data['bar_licence_no'];
$specializations = mysqli_query(
$conn,
'SELECT specialization_id, name
     FROM specializations ORDER BY name'
);
if (!$specializations) {
    die("Specialization Error: " . mysqli_error($conn));
}
$s = mysqli_prepare($conn, '
    SELECT specialization_id
    FROM lawyer_specializations
    WHERE lawyer_id = ?
    LIMIT 1
');
mysqli_stmt_bind_param($s, 'i', $lawyerId);
mysqli_stmt_execute($s);
$sp = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
$selectedSpecializationId =
(int)($sp['specialization_id'] ?? 0);
$s = mysqli_prepare($conn, '
    SELECT u.user_id, l.lawyer_id, u.full_name,
           u.email, u.phone, l.experince_years,
           l.bar_licence_no, l.bio
    FROM lawyers l
    JOIN user u ON u.user_id = l.user_id
    WHERE l.user_id = ?
');
if (!$s) {
    die("Profile Query Error: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($s, 'i', $userId);
mysqli_stmt_execute($s);
$profileResult = mysqli_stmt_get_result($s);
if (!$profileResult) {
    die("Profile Result Error: " . mysqli_error($conn));
}
require __DIR__ . '/../views/profile.php';
?>
