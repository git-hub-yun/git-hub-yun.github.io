<?php
// ini_set('display_errors','off');    # 關閉錯誤輸出
session_id(SID);
if(!isset($_SESSION)){session_start();}
setcookie("p1","");
setcookie("p2","");
setcookie("p3","reload");
header("Location: list_page.php");      // ok --> Main Menu Page
?>