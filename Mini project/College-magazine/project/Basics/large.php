<?php
if(isset($_POST['large']))
 {
  $n1=$_POST['num1'];
  $n2=$_POST['num2']; 
  $n3=$_POST['num3']; 
  if($n1 > $n2 && $n1 > $n3)
  {
	  $result=$n1;
  }
  elseif($n2 > $n3)	  
  {
	  $result=$n2;
  }
  else
  {
	  $result=$n3;
  }
 }
 if(isset($_POST['small']))
 {
  $n1=$_POST['num1'];
  $n2=$_POST['num2']; 
  $n3=$_POST['num3']; 
  if($n1 < $n2 && $n1 < $n3)
  {
	  $result=$n1;
  }
  elseif($n2 < $n3)	  
  {
	  $result=$n2;
  }
  else
  {
	  $result=$n3;
  }
 }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="251" border="1">
    <tr>
      <td width="169">Number 1</td>
      <td width="66"><label for="num1"></label>
      <input type="text" name="num1" id="num1" /></td>
    </tr>
    <tr>
      <td>Number 2</td>
      <td><label for="num2"></label>
      <input type="text" name="num2" id="num2" /></td>
    </tr>
    <tr>
      <td>Number 3</td>
      <td><label for="num3"></label>
      <input type="text" name="num3" id="num3" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="large" id="large" value="Large" />
        <input type="submit" name="small" id="small" value="Small" />
      </div></td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result ?></td>
    </tr>
  </table>
</form>
</body>
</html>