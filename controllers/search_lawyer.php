<?php
session_start();
if (!isset($_SESSION['user_id'])) {
     header('Location: login.php');
     exit();
}
require_once __DIR__ . '/../models/db.php';
$sql = "SELECT l.lawyer_id, l.experince_years, l.bio, l.consultation_fee,
               l.verification_status, u.user_id, u.full_name,
               COALESCE((SELECT GROUP_CONCAT(s.name SEPARATOR ', ')
                         FROM lawyer_specializations ls
                         JOIN specializations s ON s.specialization_id=ls.specialization_id
                         WHERE ls.lawyer_id=l.lawyer_id), '') AS specialization,
               (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.lawyer_id=l.lawyer_id) AS rating
        FROM lawyers l JOIN user u ON u.user_id=l.user_id
        WHERE u.role='lawyer' AND u.status='active'
        ORDER BY u.full_name";
$result = mysqli_query($conn, $sql);
$lawyers = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
require __DIR__ . '/../views/search_lawyer.php';
?>
