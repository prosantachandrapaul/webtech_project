<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role']??'')!=='client'){
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/db.php';
$uid=(int)$_SESSION['user_id'];
$lawyer_id=(int)($_POST['lawyer_id']??0);
$rating=(int)($_POST['rating']??0);
$comment=trim($_POST['comment']??'');
$s=mysqli_prepare($conn,'SELECT client_id FROM client WHERE user_id=?');
mysqli_stmt_bind_param($s,'i',$uid);
mysqli_stmt_execute($s);
$r=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if(!$r){
    $i=mysqli_prepare($conn,'INSERT INTO client(user_id) VALUES(?)');
    mysqli_stmt_bind_param($i,'i',$uid);
    mysqli_stmt_execute($i);
    $client_id=mysqli_insert_id($conn);
}
else{
    $client_id=(int)$r['client_id'];
}
if($lawyer_id<1 || $rating<1 || $rating>5 || $comment===''){
    $_SESSION['review_message']='Please select a rating and write a comment.';
}
else{
    $s=mysqli_prepare($conn,"SELECT lawyer_id FROM lawyers WHERE lawyer_id=?");
    mysqli_stmt_bind_param($s,'i',$lawyer_id);
    mysqli_stmt_execute($s);
    if(mysqli_fetch_assoc(mysqli_stmt_get_result($s))){
        $s=mysqli_prepare($conn,'INSERT INTO reviews(client_id,lawyer_id,rating,comment) VALUES(?,?,?,?)');
        mysqli_stmt_bind_param($s,'iiis',$client_id,$lawyer_id,$rating,$comment);
        $_SESSION['review_message']=mysqli_stmt_execute($s)?'Review submitted successfully.':'Could not submit review.';
    }
    else{
        $_SESSION['review_message']='Lawyer not found.';
    }
}
header('Location: check_profile.php?lawyer_id='.$lawyer_id);
exit();
?>
