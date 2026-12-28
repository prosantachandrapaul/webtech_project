<?php
session_start();
if (!isset($_SESSION['user_id'])) {
     http_response_code(401);
     exit('Please log in.');
}
require_once __DIR__ . '/../models/db.php';
$value = trim($_POST['value'] ?? '');
$like = '%' . $value . '%';
$sql = "SELECT l.lawyer_id,l.experince_years,l.bio,l.consultation_fee,l.verification_status,
               u.full_name,
               COALESCE((SELECT GROUP_CONCAT(s.name SEPARATOR ', ') FROM lawyer_specializations ls
                         JOIN specializations s ON s.specialization_id=ls.specialization_id
                         WHERE ls.lawyer_id=l.lawyer_id),'') AS specialization,
               (SELECT ROUND(AVG(r.rating),1) FROM reviews r WHERE r.lawyer_id=l.lawyer_id) AS rating
        FROM lawyers l JOIN user u ON u.user_id=l.user_id
        WHERE u.role='lawyer' AND u.status='active'
          AND (u.full_name LIKE ? OR COALESCE(l.bio,'') LIKE ?
               OR COALESCE(l.bar_licence_no,'') LIKE ?
               OR CAST(COALESCE(l.experince_years,0) AS CHAR) LIKE ?
               OR EXISTS (SELECT 1 FROM lawyer_specializations ls JOIN specializations sp
                          ON sp.specialization_id=ls.specialization_id
                          WHERE ls.lawyer_id=l.lawyer_id AND sp.name LIKE ?))
        ORDER BY u.full_name";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,'sssss',$like,$like,$like,$like,$like);
mysqli_stmt_execute($stmt);
$res=mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res)===0) {
     echo '<p>No lawyers found in the database.</p>';
     exit();
}
while($l=mysqli_fetch_assoc($res)) {
    $id=(int)$l['lawyer_id'];
    echo '<form action="check_profile.php" method="get">';
    echo '<h3>'.htmlspecialchars($l['full_name']).'</h3>';
    echo '<p><b>Specialization:</b> '.htmlspecialchars($l['specialization'] ?: 'Not specified').'</p>';
    echo '<p><b>Experience:</b> '.($l['experince_years']===null?'Not provided':(int)$l['experince_years'].' years').'</p>';
    echo '<p>'.htmlspecialchars($l['bio'] ?: 'No profile description added.').'</p>';
    echo '<p><b>Consultation Fee:</b> '.($l['consultation_fee']===null?'Not provided':'৳'.htmlspecialchars((string)$l['consultation_fee'])).'</p>';
    echo '<p><b>Rating:</b> '.($l['rating']===null?'No reviews yet':htmlspecialchars((string)$l['rating']).'/5').'</p>';
    echo '<p><b>Verification:</b> '.htmlspecialchars($l['verification_status']).'</p>';
    echo '<input type="hidden" name="lawyer_id" value="'.$id.'">';
    echo '<button type="submit">Check Profile</button> ';
    echo '<button type="button" onclick="location.href=\'hire.php?lawyer_id='.$id.'\'">Hire</button> ';
    echo '<button type="button" onclick="location.href=\'book.php?lawyer_id='.$id.'\'">Book</button>';
    echo '</form>';
}
?>
