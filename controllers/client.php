<?php
session_start();
 if (!isset($_SESSION['user_id']) || ($_SESSION['role']??'')!=='client') {
     header('Location: login.php');
     exit();
}
require_once __DIR__ . '/../models/db.php';
 $uid=(int)$_SESSION['user_id'];
$s=mysqli_prepare($conn,'SELECT client_id FROM client WHERE user_id=?');
 mysqli_stmt_bind_param($s,'i',$uid);
 mysqli_stmt_execute($s);
 $cr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$cr) {
     $ins=mysqli_prepare($conn,'INSERT INTO client(user_id) VALUES(?)');
     mysqli_stmt_bind_param($ins,'i',$uid);
     mysqli_stmt_execute($ins);
     $client_id=mysqli_insert_id($conn);
}
 else $client_id=(int)$cr['client_id'];
$s=mysqli_prepare($conn,"SELECT COUNT(*) AS n FROM hiring_requests WHERE client_id=? AND status IN ('pending','accepted')");
 mysqli_stmt_bind_param($s,'i',$client_id);
 mysqli_stmt_execute($s);
 $booked_count=(int)mysqli_fetch_assoc(mysqli_stmt_get_result($s))['n'];
$s=mysqli_prepare($conn,"SELECT COUNT(DISTINCT lawyer_id) AS n FROM hiring_requests WHERE client_id=? AND status='accepted' AND lawyer_id IS NOT NULL");
 mysqli_stmt_bind_param($s,'i',$client_id);
 mysqli_stmt_execute($s);
 $hired_count=(int)mysqli_fetch_assoc(mysqli_stmt_get_result($s))['n'];
$s=mysqli_prepare($conn,"SELECT CONCAT(a.hearing_date,' ',COALESCE(a.hearing_time,'')) AS next_date FROM hearing a JOIN cases c ON c.case_id=a.case_id JOIN hiring_requests h ON h.request_id=c.request_id WHERE h.client_id=? AND a.hearing_date>=CURDATE() AND a.status='scheduled' ORDER BY a.hearing_date,a.hearing_time LIMIT 1");
 mysqli_stmt_bind_param($s,'i',$client_id);
 mysqli_stmt_execute($s);
 $hr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
 $upcoming_hire_date=$hr['next_date']??'No Upcoming Hearing';
require __DIR__ . '/../views/client.php';
?>