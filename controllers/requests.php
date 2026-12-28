<?php
session_start();
if(!isset($_SESSION['user_id'])||($_SESSION['role']??'')!=='lawyer'){
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/db.php';
$uid=(int)$_SESSION['user_id'];
$message='';
$s=mysqli_prepare($conn,'SELECT lawyer_id FROM lawyers WHERE user_id=?');
mysqli_stmt_bind_param($s,'i',$uid);
mysqli_stmt_execute($s);
$lr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if(!$lr)die('Lawyer profile not found.');
$lawyerId=(int)$lr['lawyer_id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $requestId=(int)($_POST['requestId']??0);
    $status=$_POST['status']??'';
    if(!in_array($status,['accepted','rejected'],true))$message='Invalid request status.';
    else{
        mysqli_begin_transaction($conn);
        $s=mysqli_prepare($conn,"UPDATE hiring_requests SET status=?,responded_at=NOW() WHERE request_id=? AND lawyer_id=? AND status='pending'");
        mysqli_stmt_bind_param($s,'sii',$status,$requestId,$lawyerId);
        $ok=mysqli_stmt_execute($s)&&mysqli_stmt_affected_rows($s)>0;
        if($ok&&$status==='accepted'){
            $q=mysqli_prepare($conn,'SELECT h.request_id,cc.name,h.description FROM hiring_requests h LEFT JOIN case_categories cc ON cc.category_id=h.category_id WHERE h.request_id=? AND h.lawyer_id=?');
            mysqli_stmt_bind_param($q,'ii',$requestId,$lawyerId);
            mysqli_stmt_execute($q);
            $req=mysqli_fetch_assoc(mysqli_stmt_get_result($q));
            if($req){
                $title=trim(($req['name']??'Legal Case').' - Request #'.$requestId);
                $i=mysqli_prepare($conn,'INSERT INTO cases(request_id,title,description,status) VALUES(?,?,?,\'open\')');
                mysqli_stmt_bind_param($i,'iss',$requestId,$title,$req['description']);
                $ok=mysqli_stmt_execute($i);
            }
        }
        if($ok){
            mysqli_commit($conn);
            $message='Request '.$status.'.';
        }
        else{
            mysqli_rollback($conn);
            $message='Request could not be updated.';
        }
    }
}
require __DIR__.'/../views/requests.php';
?>