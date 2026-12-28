<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role']??'')!=='client'){
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/db.php';
$user_id=(int)$_SESSION['user_id'];
$message='';
$nid='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $fullName=trim($_POST['fullName']??'');
    $email=trim($_POST['email']??'');
    $phone=trim($_POST['phone']??'');
    $address=trim($_POST['address']??'');
    if($fullName==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)){
        $message='Please enter a valid name and email.';
    }
    else{
        $s=mysqli_prepare($conn,'UPDATE user SET full_name=?,email=?,phone=? WHERE user_id=?');
        mysqli_stmt_bind_param($s,'sssi',$fullName,$email,$phone,$user_id);
        if(mysqli_stmt_execute($s)){
            $p=mysqli_prepare($conn,'INSERT INTO client(user_id,address) VALUES(?,?) ON DUPLICATE KEY UPDATE address=VALUES(address)');
            mysqli_stmt_bind_param($p,'is',$user_id,$address);
            if(mysqli_stmt_execute($p)){
                $_SESSION['full_name']=$fullName;
                $message='Profile updated successfully.';
            }
            else{
                $message='Profile update failed: '.mysqli_error($conn);
            }
        }
        else{
            $message='Profile update failed. Check whether the email is already used.';
        }
    }
}
$s=mysqli_prepare($conn,'SELECT u.full_name,u.email,u.phone,c.address FROM user u LEFT JOIN client c ON c.user_id=u.user_id WHERE u.user_id=?');
mysqli_stmt_bind_param($s,'i',$user_id);
mysqli_stmt_execute($s);
$r=mysqli_fetch_assoc(mysqli_stmt_get_result($s));
$fullName=$r['full_name']??'';
$email=$r['email']??'';
$phone=$r['phone']??'';
$address=$r['address']??'';
require __DIR__.'/../views/profilechanges.php';
?>
