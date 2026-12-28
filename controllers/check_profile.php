<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'client') {
    header('Location: login.php');
    exit();
}
require_once __DIR__ . '/../models/db.php';
$lawyer_id = (int)($_GET['lawyer_id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT l.*, u.user_id, u.full_name, u.email, u.phone,
    COALESCE((SELECT GROUP_CONCAT(s.name SEPARATOR ', ') FROM lawyer_specializations ls JOIN specializations s ON s.specialization_id=ls.specialization_id WHERE ls.lawyer_id=l.lawyer_id),'') AS specialization,
    (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.lawyer_id=l.lawyer_id) AS rating
    FROM lawyers l JOIN user u ON u.user_id=l.user_id
    WHERE l.lawyer_id=? AND u.role='lawyer' AND u.status='active' LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $lawyer_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$lawyer = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
$error = '';
$reviews = [];
if (!$lawyer) {
    http_response_code(404);
    $error = 'Lawyer not found.';
    $user_id = 0;
    $name = $specialization = $experience_years = $rating = $consultation_fee = $bio = $verification_status = '';
} else {
    $user_id = (int)$lawyer['user_id'];
    $name = $lawyer['full_name'] ?? '';
    $specialization = $lawyer['specialization'] ?? '';
    // The existing database and lawyer listing use the column spelling experince_years.
    $experience_years = $lawyer['experince_years'] ?? '';
    $rating = $lawyer['rating'] ?? 'No reviews yet';
    $consultation_fee = $lawyer['consultation_fee'] ?? '';
    $bio = $lawyer['bio'] ?? '';
    $verification_status = $lawyer['verification_status'] ?? '';
    $reviewStmt = mysqli_prepare($conn, "SELECT u.full_name, r.rating, r.comment FROM reviews r JOIN client c ON c.client_id=r.client_id JOIN user u ON u.user_id=c.user_id WHERE r.lawyer_id=?");
    if ($reviewStmt) {
        mysqli_stmt_bind_param($reviewStmt, 'i', $lawyer_id);
        mysqli_stmt_execute($reviewStmt);
        $reviewResult = mysqli_stmt_get_result($reviewStmt);
        if ($reviewResult) $reviews = mysqli_fetch_all($reviewResult, MYSQLI_ASSOC);
        mysqli_stmt_close($reviewStmt);
    }
}
require __DIR__ . '/../views/check_profile.php';
?>
