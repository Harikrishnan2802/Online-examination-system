<?php
include_once 'dbConnection.php';
session_start();

// ================= ADD QUIZ =================
if(@$_GET['q']=='addquiz' && $_SERVER['REQUEST_METHOD']=='POST'){
    $title = $_POST['title'];
    $total = $_POST['total'];
    $sahi  = $_POST['sahi'];
    $time  = $_POST['time'];
    $desc  = $_POST['desc'];

    $eid = uniqid();
    mysqli_query($con,"INSERT INTO quiz(eid,title,total,sahi,time,description,date) VALUES('$eid','$title','$total','$sahi','$time','$desc',NOW())");

    header("location:dash.php?q=4&step=2&eid=$eid&total=$total");
    exit();
}

// ================= ADD QUESTION =================
if(@$_GET['q']=='addquestion' && $_SERVER['REQUEST_METHOD']=='POST'){
    $eid = $_GET['eid'];
    $sn  = $_GET['sn'];
    $total = $_GET['total'];

    $qns = $_POST['qns'];
    $answer = $_POST['answer'];

    mysqli_query($con,"INSERT INTO questions(eid,sn,qns) VALUES('$eid','$sn','$qns')");
    $qid = mysqli_insert_id($con);

    for($i=1;$i<=4;$i++){
        $opt = $_POST['option'.$i];
        $correct = ($i == $answer) ? 1 : 0;
        mysqli_query($con,"INSERT INTO options(qid,`option`,correct) VALUES('$qid','$opt','$correct')");
    }

    $next = $sn + 1;
    if($next <= $total){
        header("location:dash.php?q=4&step=2&eid=$eid&total=$total&sn=$next");
    } else {
        echo "<script>alert('All questions added!');window.location='dash.php?q=0';</script>";
    }
    exit();
}
?>
