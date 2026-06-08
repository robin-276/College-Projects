<?php
include('../Assets/Connection/Connection.php');
session_start();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Profile</title>
</head>
<body>
<a href="Myprofile.php">Profile</a>&nbsp;
<a href="Editprofile.php">Edit Profile</a>&nbsp;
<a href="Gallery.php">Gallery</a>&nbsp;
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
  <?php
	 $sel="select * from tbl_admin u inner join tbl_department d on u.dep_id=d.dep_id where admin_id='".$_SESSION['aid']."'";
	$result=$con->query($sel);
	$data=$result->fetch_assoc();
	?>
    <tr>
      <td colspan="2"><img src="../Assets/Files/Admin/<?php echo $data['admin_photo'];?>" width="100%"></td>
    </tr>
    <tr>
      <td width="116">Name</td>
      <td width="68"><?php echo $data['admin_name'];?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['admin_email'];?></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><?php echo $data['dep_name'];?></td>
    </tr>
 
  </table>
</form>
</body>
</html>

