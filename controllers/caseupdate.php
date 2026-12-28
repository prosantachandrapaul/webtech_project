<?php
session_start();
if(!isset($_SESSION['user_id']) || ($_SESSION['role']??'')!=='client'){
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/db.php';
$uid=(int)$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['Title'])){
    $category=(int)($_POST['caseCategory']??0);
    $lawyerRaw=trim((string)($_POST['preferredLawyer']??''));
    $lawyer=$lawyerRaw!==''?(int)$lawyerRaw:null;
    $title=trim($_POST['Title']??'');
    $opposing=trim($_POST['opposingParty']??'');
    $desc=trim($_POST['Description']??'');
    if(!$category || $title==='' || $desc===''){
        $_SESSION['case_message']='Please complete all required fields.';
        header('Location: submit_detail.php');
        exit();
    }
    $s=mysqli_prepare($conn,'SELECT category_id FROM case_categories WHERE category_id=?');
    mysqli_stmt_bind_param($s,'i',$category);
    mysqli_stmt_execute($s);
    if(!mysqli_fetch_assoc(mysqli_stmt_get_result($s))){
        $_SESSION['case_message']='Selected category is invalid.';
        header('Location: submit_detail.php');
        exit();
    }
    if($lawyer!==null){
        $s=mysqli_prepare($conn,"SELECT lawyer_id FROM lawyers l JOIN user u ON u.user_id=l.user_id WHERE l.lawyer_id=? AND u.role='lawyer' AND u.status='active'");
        mysqli_stmt_bind_param($s,'i',$lawyer);
        mysqli_stmt_execute($s);
        if(!mysqli_fetch_assoc(mysqli_stmt_get_result($s))){
            $_SESSION['case_message']='Selected lawyer is not available.';
            header('Location: submit_detail.php');
            exit();
        }
    }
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
    $fullDesc='Case title: '.$title.($opposing!==''?"\nOpposing party: ".$opposing:'')."\n".$desc;
    $s=mysqli_prepare($conn,"INSERT INTO hiring_requests(client_id,lawyer_id,category_id,description,status) VALUES(?,?,?,?,'pending')");
    mysqli_stmt_bind_param($s,'iiis',$client_id,$lawyer,$category,$fullDesc);
    if(mysqli_stmt_execute($s)){
        $_SESSION['case_message']='Case details submitted successfully.';
    }
    else{
        $_SESSION['case_message']='Submission failed: '.mysqli_error($conn);
    }
}
header('Location: client.php?submitted=1');
exit();
?>
