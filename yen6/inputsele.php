<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>輸入過濾條件</title>
</head>
<body>
<h1 align="center" >Input Selete 條件</h1>
<p align="center">查詢關鍵字</p>

<form id="form1" method="post" action="#" onSubmit="return check_data();">
<p align="center">開頭：<input type="text" id='p1' name='p1' ></p>
<p align="center">包含：<input type="text" id='p2' name='p2' ></p>
  <p align="center"><input type="submit" value="送出" style="background-color:Red;" >
                    &nbsp;  &nbsp;  &nbsp;
                    <input type="reset"  value="清空"></p>
</form>

<script>
document.getElementById('form1').onsubmit = function(){ return check_data(); };

function check_data()
{
    var flag = true;
    var pp1 = document.getElementById('p1').value;
    var pp2 = document.getElementById('p2').value;
   // var pp2 = document.getElementById('p2').value;
   
    document.cookie = "p1=" + pp1;
    document.cookie = "p2=" + pp2;

    document.cookie = "p3='reload'";
    
    document.write(pp1);
    document.write(pp2);
    document.write("====<br>");
    // document.write(document.cookie);

        // header("Location: select_list.php");
    

    window.close();
    opener.location.reload(true); 
    //header("Location: select_list.php?page=1");
//    location.href= ('list_page.php')
    opener.location.reload('list_page.php?page=1');    
   // location.pathname= ('list_page.php?page=1');
    return flag;
}
</script>

</body>
</html>




