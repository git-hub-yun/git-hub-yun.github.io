<?php 
ini_set('display_errors','off');    # 關閉錯誤輸出
// ini_set('display_errors','on');     # 開啟錯誤輸出
// error_reporting(E_ALL & ~E_NOTICE)  # 設定輸出錯誤類型
session_id(SID);
if(!isset($_SESSION)){session_start();}
session_destroy();               //第二種方法則會將全部的 session 清除。
// Session("Passed") = False 
// unset($_SESSION['變數名稱']); //第一種方法是直接給變數名稱
date_default_timezone_set("Asia/Taipei");  // 時區
// localStorage.clear();
 $_SESSION["Passed"] = '0';
 $_SESSION["id"]     = '';
 setcookie("p1","");
 setcookie("p2","");
 setcookie("p3","");
?>


<html>
<title>元享實業股份有限公司</title>
<meta charset="UTF-8">
<body bgcolor=#000000 text=#ffff00 link=#ffffff vlink=#ffffff alink=#ffffff leftmargin=0 topmargin=0>
<br><p align="center"><img border="0" width="300" src="images/logo_ynhn.JPG"></p>
<center>
<form method="post" Action=confirm.php>
    <h2><font color=#ff0000>█ 登入作業 █</font></h2>
    <table CELLSPACING=0 CELLPADDING=4 border=0>
    <tr>
        <td><font size=4 >  帳號：</font></td>
        <td><input type=text name="id" size=10><font face=arial ></font></td>
    </tr>
    <tr>
        <td><font size=4>  密碼：</font></td>
        <td><input type=password name="pwd" size=10></td>
    </tr>
    <tr>
        <td><input type=hidden name="tim" size=20 value="<?php echo time();?>"> </td>
        <td><input type=hidden name="flag" value="post"><input type=image width="30" src="images/atecbull3.gif" border=0></td>
    </tr>
    </table>
</form>
</html>