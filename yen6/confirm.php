<?php
ini_set('display_errors','off');    # 關閉錯誤輸出
session_id(SID);
if(!isset($_SESSION)){session_start();}
include 'config.php';

$pwd  =(isset($_POST["pwd"])) ?$_POST["pwd"] :"";
$flag =(isset($_POST["flag"]))?$_POST["flag"]:"";
$id   =(isset($_POST["id"]))  ?$_POST["id"]  :"";
$tim  =(isset($_POST["tim"])) ?$_POST["tim"] :"";

//if ($tim==""){ header("Location: error1.php");}

$pdo = db_open(); 
$sqlstr = "select * from user where u_no = '$id' And u_password = '$pwd' ";
$sth = $pdo->query($sqlstr) or die(ERROR_QUERY.'<br />'.print_r($pdo->errorInfo(),TRUE));
$row = $sth->fetch(PDO::FETCH_ASSOC);
if ($row["u_no"]<>$id)
 {
    //  echo ' Login Error ID ='. $id;
    $_SESSION["Passed"] = '0'; 
    header("Location: error1.php");
 }
 else
 {
    // echo 'ID = ' . $row["id"] . ' Password = ' . $row["password"] .  "<br>\n";
    // 取得部門
    // $_SESSION["id"]    = $row["u_no"];
    // $_SESSION["user"]  = $row["u_name"];
    setcookie("p1","");
    setcookie("p2","");
    setcookie("p3","");
    //
    $pdo = null;
    $_SESSION["Passed"] = '1'; 
    header("Location: index1.php");      // ok --> Main Menu Page
    
 }  
?>