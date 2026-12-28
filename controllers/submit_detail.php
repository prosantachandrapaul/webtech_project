<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role']??'')!=='client'){
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/db.php';
$categories=mysqli_query($conn,'SELECT category_id,name FROM case_categories ORDER BY name');
$lawyers=mysqli_query($conn,"SELECT l.lawyer_id,u.full_name FROM lawyers l JOIN user u ON u.user_id=l.user_id WHERE u.role='lawyer' AND u.status='active' ORDER BY u.full_name");
require __DIR__.'/../views/submit_detail.php';
?>
