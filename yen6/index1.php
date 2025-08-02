<?php
ini_set('display_errors','off');    # 關閉錯誤輸出
session_id(SID);
if(!isset($_SESSION)){session_start();}

//    if($_SESSION["Passed"]<>'1'){
        //重定向瀏覽器 
  //  header("Location: index.php"); 
    //確保重定向後，後續代碼不會被執行 
 //   exit;
//}

$html = <<< HEREDOC
<h1> Stock 資料管理系統 ─ SQLite3版本</h1>
<p><a href="list_page.php"> 中壢 Stock </a></p>
<hr>
<hr>
<p><a href="list_page6.php">淡水 Stock </a></p>
<hr>
HEREDOC;
include 'pagemake.php';
pagemake($html);
?>