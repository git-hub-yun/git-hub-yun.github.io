<?php
ini_set('display_errors','off');    # 關閉錯誤輸出
session_id(SID);
if(!isset($_SESSION)){session_start();}

/*
<a href="list_page.php">淡水廠</a> |
<a href="https://www.yenhsion.com">簡體官網</a> |
<a href="https://www.ynhn.com">繁體官網</a> |
////////////////////////////////////////////

加上一格全形空白  -->    &emsp;
*/

function pagemake($content="", $head="")
{  
$html = <<< HEREDOC
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>元享資料庫系統</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="style.css" rel="stylesheet" type="text/css">
{$head}
</head>
<body>

<table width="860" border="0" bgcolor="#AAFFEE" align="center">
  <tr>
    <td><H2 align="center">元享實業資料管理系統</H2></td>
  </tr>
  <tr>
    <td bgcolor="#FF9900">
    	 <a href="index1.php" target="_top">首頁</a> | 庫存查詢 系列：
    	 <a href="list_page.php">中壢廠&emsp;</a> |
       <a href="index.php">登出</a> |
       <a href="list_page6.php">淡水廠&emsp;</a> |
    	 <a href="page.php?op=PAGE&code=note2">說明</a> | 
    </td>
  </tr>
  <tr>
    <td>
    	{$content}
    	<p>&nbsp;</p>
    </td>
  </tr>
  <tr>
    <td bgcolor="#FF9900"><p align="center">Yenhsion Industrial Co., Ltd.   ©版權聲明 2020.04.09</p></td>
  </tr>
</table>
</body>
</html>  
HEREDOC;

echo $html;
}

?>