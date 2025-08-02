<?php
ini_set('display_errors','off');    # 關閉錯誤輸出
session_id(SID);
if(!isset($_SESSION)){session_start();}
if($_SESSION["Passed"]<>'1'){
   //if($_COOKIE["PPass"]<>'1'){
      //重定向瀏覽器 
      header("Location: index.php"); 
      //確保重定向後，後續代碼不會被執行 
      exit;
   }
 
// 含分頁之資料列表
include 'config.php';
include 'utility.php';


// p1 Cookie like %xxx  
$p1= isset($_COOKIE["p1"])? $_COOKIE["p1"] :"";

// p2 Cookie like %xxx%
$p2= isset($_COOKIE["p2"])? $_COOKIE["p2"] :"";

$p3= isset($_COOKIE["p3"])? $_COOKIE["p3"] :"";
// p3 Cookie 用來判斷 是否 ReLoad 網頁 Page = 1
if ($p3 <> ''){
   $page = 1;
   setcookie("p3","");}
else{   
   $page = isset($_GET['page']) ? $_GET['page'] : 1;}     // 目前的頁碼

$numpp = 20;  // 每頁的筆數

// 連接資料庫
$pdo = null;
$pdo6 = db_open6(); 
// 取得 UPDate time
$sqlstr = "SELECT UTIME FROM LASTTIME ";
$sth = $pdo6->query($sqlstr) or die(ERROR_QUERY.'<br />'.print_r($pdo6->errorInfo(),TRUE));
if($row = $sth->fetch(PDO::FETCH_ASSOC))
{
   $UTime = $row['UTIME'];
//   $UTime = iconv("utf-8", "big5", $UTime);
   $UTime = iconv("big5","utf-8" ,$UTime);
}
// 取得分頁所需之資訊 (總筆數、總頁數、擷取記錄之起始位置)
$sqlstr = "SELECT count(*) as total_rec FROM ASTOCK  WHERE  key_stk like  '$p1%'  AND   key_stk || rem_stk like '%$p2%' ";
$sth = $pdo6->query($sqlstr) or die(ERROR_QUERY.'<br />'.print_r($pdo6->errorInfo(),TRUE));
if($row = $sth->fetch(PDO::FETCH_ASSOC))
{
   $total_rec = $row['total_rec'];
}
$total_page = ceil($total_rec / $numpp);  // 計算總頁數
$tmp_start = ($page-1) * $numpp;  // 從第幾筆記錄開始抓取資料

// 寫出 SQL 語法
$sqlstr = "SELECT key_stk,now_stk,rem_stk  FROM ASTOCK WHERE  key_stk like  '$p1%'  AND   key_stk || rem_stk like '%$p2%' ORDER BY key_stk ";
$sqlstr .= " LIMIT " . $tmp_start . "," . $numpp;

// 執行SQL及處理結果
$data = '';
$sth = $pdo6->query($sqlstr) or die(ERROR_QUERY.'<br />'.print_r($pdo6->errorInfo(),TRUE));
$i = 0;
while($row = $sth->fetch(PDO::FETCH_ASSOC))
{
   $key_stk = convert_to_html($row['KEY_STK']);
/*
   $key1 = convert_to_html($row['NAME_KEY']);
   $key2 = convert_to_html($row['SPA_KEY']);
   $key3 = convert_to_html($row['WW_KEY']);
   $key4 = convert_to_html($row['BAT_KEY']);
 */
   $key1 = mb_substr($key_stk,0,13);
   $key2 =    substr($key_stk,13,13);
   $key3 = mb_substr($key_stk,26,4);
   $key4 = mb_substr($key_stk,30,10);

   $now_stk    = convert_to_html($row['NOW_STK']);
   $now_stk    = ($now_stk=='')? '0.00': $now_stk;
   $now_stk    = number_format($now_stk, 2, '.', ',');
   $rem_stk    = convert_to_html($row['REM_STK']);
   $color = ((($i++)%2)==0) ? '#FFCC00' : '#FFFFFF';
                             // FFCC00
   $data .= <<< HEREDOC
<tr bgcolor={$color}>
   <td>{$key1}</td>
   <td>{$key2}</td>
   <td ALIGN=right>{$key3}</td>
   <td>{$key4}</td>
   <td ALIGN=right>{$now_stk}</td>
   <td>{$rem_stk}</td>
</tr>
HEREDOC;
}

// ------ 分頁處理開始 -------------------------------------
// 處理分頁之超連結：上一頁、下一頁、第一首、最後頁
$lnk_pageprev = '?page=' . (($page==1)?(1):($page-1));
$lnk_pagenext = '?page=' . (($page==$total_page)?($total_page):($page+1));
$lnk_pagehead = '?page=1';
$lnk_pagelast = '?page=' . $total_page;

// 處理各頁之超連結：列出所有頁數 (暫未用到，保留供參考)
$lnk_pagelist = "";
for($i=1; $i<=$page-1; $i++)
{ $lnk_pagelist .= '<a href="?page='.$i.'">'.$i.'</a>'; }
$lnk_pagelist .= '[' . $i . ']';
for($i=$page+1; $i<=$total_page; $i++)
{ $lnk_pagelist .= '<a href="?page='.$i.'">'.$i.'</a>'; }

// 處理各頁之超連結：下拉式跳頁選單
$lnk_pagegoto  = '<form method="GET" action="" style="margin:0;">';
$lnk_pagegoto .= '<select name="page" onChange="submit();">';
for($i=1; $i<=$total_page; $i++)
{
   $is_current = (($i-$page)==0) ? ' SELECTED' : '';
   $lnk_pagegoto .= '<option' . $is_current . '>' . $i . '</option>';
}
$lnk_pagegoto .= '</select>';
$lnk_pagegoto .= '</form>';
$aa = "";
$aa .= ($p1 <> '')?"開頭為 : [" . $p1 ."] / ":"";
$aa .= ($p2 <> '')?"包含為 : [" . $p2 ."]  ":"";

// 將各種超連結組合成HTML顯示畫面
$ihc_navigator  = <<< HEREDOC
<table border="0" align="center">
    <tr>
    <td> {$aa}</td>
    <td>頁數：{$page} / {$total_page} &nbsp;</td>
       <td>
        <a href="{$lnk_pagehead}">第一頁</a> 
        <a href="{$lnk_pageprev}">上一頁</a> 
        <a href="{$lnk_pagenext}">下一頁</a> 
        <a href="{$lnk_pagelast}">最末頁</a> &nbsp;&nbsp;
        </td>
        <td>移至頁數：</td>
        <td>{$lnk_pagegoto}</td>
    </tr>
</table>
HEREDOC;
// ------ 分頁處理結束 -------------------------------------
//
        // 網頁輸出        
/*
        <th align="center">
            <a href="inputsele_corp.php" onclick="window.open(this.href, '', 'width=400,height=250,top=3,left=350');  return false;">*代號&公司*</a>
        </th>

      <th width="20%">品名</th>
*/
//
//
//

$html = <<< HEREDOC
<h3 align="center"><a style="background-color:#eeffee;" href="reset6.php">[淡水廠]</a>共有 $total_rec 筆記錄, 更新 : $UTime </h3>
{$ihc_navigator}
<table BGCOLOR= '#ffffFF' BORDER=1 CELLSPACING=0  width= 90% ALIGN=center>
   <tr>
      <th align="center" width="20%">
          <a href="inputsele.php" style="background-color:Red;" onclick="window.open(this.href, '', 'width=400,height=250,top=3,left=350'); return false;">*品名*</a>
      </th>
      <th width="20%">規格</th>
      <th width="8%">重量</th>
      <th width="10%">批號</th>
      <th width="10%">庫存</th>
      <th width="32%">備註</th>
   </tr>
{$data}
      <tr>
      <th align="center" width="20%">
         <a href="inputsele.php" style="background-color:Red;" onclick="window.open(this.href, '', 'width=400,height=250,top=3,left=350'); return false;">*品名*</a>
      </th>
      <th width="20%">規格</th>
      <th width="8%">重量</th>
      <th width="10%">批號</th>
      <th width="10%">庫存</th>
      <th width="32%">備註</th>
      </tr>
</table>
{$ihc_navigator}
HEREDOC;

include 'pagemake.php';
pagemake($html);
?>