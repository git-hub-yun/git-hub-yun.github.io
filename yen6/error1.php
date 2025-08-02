<?php 
if(!isset($_SESSION)){session_start();}
session_destroy();            //第二種方法則會將全部的 session 清除。
// $_COOKIE['p1']      = '';
// $_COOKIE['p2']      = '';
setcookie("p1","");
setcookie("p2","");
setcookie("p3","");

?>
<HTML>
<HEAD>
<TITLE>錯誤 </TITLE>
</HEAD>
<BODY align="center" BGCOLOR="ffffee" color="#FF0000" size="4" >
<p align="center"><img border="0" src="images/didown.gif"></p>
<font color="#FF0000" size="4" align="center">
密碼驗證錯誤  !請重新鍵入正確的 "帳號" 和 "密碼"</font></br></p>    
<p><font color="#800000" size="6"></font></p>   
<p><font color="#FF0000" size="4"><BR>   
</font><a href="index.php">回上一頁</a></p> 
</BODY> 
</HTML> 