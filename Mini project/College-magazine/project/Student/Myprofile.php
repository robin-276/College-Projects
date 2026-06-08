<?php
include('../Assets/Connection/Connection.php');
session_start();

?>
<?php include("Head.php") ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>
<body>

<form id="form1" name="form1" method="post" action="">
  <table width="250" border="1" align="center">
  <?php
	$sel="select * from tbl_user u inner join tbl_department d on u.dep_id=d.dep_id where user_id='".$_SESSION['sid']."'";
	$result=$con->query($sel);
	$data=$result->fetch_assoc();
	?>
    <tr>
      <td colspan="2"><img src="../Assets/Files/User/<?php echo $data['user_photo'];?>" width="100%"></td>
    </tr>
    <tr>
      <td width="116">Name</td>
      <td width="118"><?php echo $data['user_name'];?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['user_email'];?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['user_contact'];?></td>
    </tr>
    <tr>
      <td>Department</td>
      <td><?php echo $data['dep_name'];?></td>
    </tr>
    <tr>
      <td colspan="2"><a href="Editprofile.php">Edit Profile</a>&nbsp;<a href="ChangePassword.php">Change Password</a>
      </td>
    </tr>
  </table>

</form>
</body>
</html>

<?php include("Foot.php") ?>
