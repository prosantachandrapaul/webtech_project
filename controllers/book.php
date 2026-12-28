<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '')!=='client') {
     header('Location: login.php');
     exit();
}
require_once __DIR__ . '/../models/db.php';
$uid=(int)$_SESSION['user_id'];
 $lawyer_id=(int)($_GET['lawyer_id'] ?? $_POST['lawyer_id'] ?? 0);
$message='';
 $error='';
 $name='Lawyer not found';
 $availability_id='';
 $available_date='';
 $start_time='';
 $end_time='';
 $is_booked=0;
$s=mysqli_prepare($conn,'SELECT client_id FROM client WHERE user_id=?');
 mysqli_stmt_bind_param($s,'i',$uid);
 mysqli_stmt_execute($s);
$cr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if(!$cr){
    $i=mysqli_prepare($conn,'INSERT INTO client(user_id) VALUES(?)');
    mysqli_stmt_bind_param($i,'i',$uid);
    mysqli_stmt_execute($i);
    $client_id=mysqli_insert_id($conn);
}
else{
    $client_id=(int)$cr['client_id'];
}
$s=mysqli_prepare($conn,"SELECT u.full_name FROM lawyers l JOIN user u ON u.user_id=l.user_id WHERE l.lawyer_id=? AND u.role='lawyer' AND u.status='active'");
mysqli_stmt_bind_param($s,'i',$lawyer_id);
mysqli_stmt_execute($s);
$lr=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if($lr)$name=$lr['full_name'];
if(isset($_POST['book_btn'])){
    $aid=(int)($_POST['availability_id']??0);
    mysqli_begin_transaction($conn);
    $s=mysqli_prepare($conn,"SELECT availability_id FROM lawyer_availability WHERE availability_id=? AND lawyer_id=? AND is_booked=0 AND available_date>=CURDATE() FOR UPDATE");
    mysqli_stmt_bind_param($s,'ii',$aid,$lawyer_id);
    mysqli_stmt_execute($s);
    $slot=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if($slot){
        $i=mysqli_prepare($conn,"INSERT INTO appointments(client_id,availability_id,status) VALUES(?,?,'pending')");
        mysqli_stmt_bind_param($i,'ii',$client_id,$aid);
        if(mysqli_stmt_execute($i)){
            $u=mysqli_prepare($conn,'UPDATE lawyer_availability SET is_booked=1 WHERE availability_id=?');
            mysqli_stmt_bind_param($u,'i',$aid);
            mysqli_stmt_execute($u);
            mysqli_commit($conn);
            $message='Appointment request submitted.';
        }
        else{
            mysqli_rollback($conn);
            $error='Could not book this slot.';
        }
    }
    else{
        mysqli_rollback($conn);
        $error='This time slot is no longer available.';
    }
}
if(isset($_POST['cancel_booking'])){
    $aid=(int)($_POST['availability_id']??0);
    $s=mysqli_prepare($conn,"SELECT appointment_id FROM appointments WHERE client_id=? AND availability_id=? AND status IN ('pending','confirmed')");
    mysqli_stmt_bind_param($s,'ii',$client_id,$aid);
    mysqli_stmt_execute($s);
    $ap=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if($ap){
        mysqli_begin_transaction($conn);
        $d=mysqli_prepare($conn,"UPDATE appointments SET status='cancelled' WHERE appointment_id=?");
        mysqli_stmt_bind_param($d,'i',$ap['appointment_id']);
        mysqli_stmt_execute($d);
        $u=mysqli_prepare($conn,'UPDATE lawyer_availability SET is_booked=0 WHERE availability_id=?');
        mysqli_stmt_bind_param($u,'i',$aid);
        mysqli_stmt_execute($u);
        mysqli_commit($conn);
        $message='Appointment cancelled.';
    }
    else $error='Appointment not found.';
}
$slots=[];
if($lr){
    $s=mysqli_prepare($conn,'SELECT availability_id,available_date,start_time,end_time,is_booked FROM lawyer_availability WHERE lawyer_id=? AND is_booked=0 AND available_date>=CURDATE() ORDER BY available_date,start_time');
    mysqli_stmt_bind_param($s,'i',$lawyer_id);
    mysqli_stmt_execute($s);
    $slots=mysqli_fetch_all(mysqli_stmt_get_result($s),MYSQLI_ASSOC);
}
require __DIR__ . '/../views/book.php';
?>
