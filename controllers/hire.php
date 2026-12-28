<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'client') {
     header('Location: login.php');
     exit();
}
require_once __DIR__ . '/../models/db.php';
$uid=(int)$_SESSION['user_id'];
$lawyer_id=(int)($_GET['lawyer_id'] ?? $_POST['lawyer_id'] ?? 0);
$message='';
 $error='';
 $request_id='';
 $status='Not submitted';
 $requested_at='';
 $responded_at='Not Responded Yet';
$client_id=0;
$s=mysqli_prepare($conn,'SELECT client_id FROM client WHERE user_id=?');
 mysqli_stmt_bind_param($s,'i',$uid);
 mysqli_stmt_execute($s);
$r=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$r) {
     $i=mysqli_prepare($conn,'INSERT INTO client(user_id) VALUES(?)');
     mysqli_stmt_bind_param($i,'i',$uid);
     mysqli_stmt_execute($i);
     $client_id=mysqli_insert_id($conn);
}
else $client_id=(int)$r['client_id'];
$valid_lawyer_id=$lawyer_id;
 $lawyer_name='';
 $description='';
 $valid_category_id='';
$s=mysqli_prepare($conn,"SELECT u.full_name FROM lawyers l JOIN user u ON u.user_id=l.user_id WHERE l.lawyer_id=? AND u.role='lawyer' AND u.status='active'");
mysqli_stmt_bind_param($s,'i',$lawyer_id);
 mysqli_stmt_execute($s);
 $lr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$lr) {
     $error='Lawyer not found or inactive.';
     $valid_lawyer_id='';
}
else $lawyer_name=$lr['full_name'];
$categories=mysqli_query($conn,'SELECT category_id,name FROM case_categories ORDER BY name');
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['hire_btn']) && $valid_lawyer_id!=='') {
    $category=(int)($_POST['category_id'] ?? 0);
     $description=trim($_POST['description'] ?? '');
    if (!$category || $description==='') $error='Select a case category and enter a description.';
    else {
        $s=mysqli_prepare($conn,"INSERT INTO hiring_requests(client_id,lawyer_id,category_id,description,status) VALUES(?,?,?,?,'pending')");
        mysqli_stmt_bind_param($s,'iiis',$client_id,$lawyer_id,$category,$description);
        if(mysqli_stmt_execute($s)){
             $request_id=mysqli_insert_id($conn);
             $status='pending';
             $requested_at=date('Y-m-d H:i:s');
             $valid_category_id=$category;
             $message='Hiring request submitted successfully.';
        }
        else $error='Could not submit request: '.mysqli_error($conn);
    }
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['cancel_hire'])) {
    $rid=(int)($_POST['request_id'] ?? 0);
    $s=mysqli_prepare($conn,"UPDATE hiring_requests SET status='rejected',responded_at=NOW() WHERE request_id=? AND client_id=? AND status='pending'");
    mysqli_stmt_bind_param($s,'ii',$rid,$client_id);
    if(mysqli_stmt_execute($s) && mysqli_stmt_affected_rows($s)>0){
        $message='Pending hiring request cancelled.';
        $status='rejected';
    }
    else $error='Pending request could not be cancelled.';
}
$s=mysqli_prepare($conn,"SELECT request_id,category_id,description,status,requested_at,responded_at FROM hiring_requests WHERE client_id=? AND lawyer_id=? ORDER BY request_id DESC LIMIT 1");
mysqli_stmt_bind_param($s,'ii',$client_id,$lawyer_id);
 mysqli_stmt_execute($s);
 $req=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if($req){
    $request_id=$req['request_id'];
    $valid_category_id=$req['category_id'];
    $description=$req['description'];
    $status=$req['status'];
    $requested_at=$req['requested_at'];
    $responded_at=$req['responded_at'] ?: 'Not Responded Yet';
}
require __DIR__ . '/../views/hire.php';
?>
