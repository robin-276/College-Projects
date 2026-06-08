<?php
include('../Assets/Connection/Connection.php');
session_start();

$sel="select * from tbl_user where user_id='".$_SESSION['sid']."'";
$result=$con->query($sel);
$data=$result->fetch_assoc();

$dbpass=$data['user_password'];

if(isset($_POST['btn_submit']))
{
	$old=$_POST['txt_oldpass'];
	$newpass=$_POST['txt_newpass'];
	$cpass=$_POST['txt_repass'];
	
	if($old==$dbpass)
	{
		if($newpass==$cpass)
		{
			if($newpass==$dbpass)
			{
				?>
     			<script>
	 			alert('Already Used');
	 			window.location="ChangePassword.php";
	 			</script>
     			<?php
			}
			else
			{
				$upqry="update tbl_user set user_password='".$newpass."' where user_id= '".$_SESSION['sid']."'";
				if($con->query($upqry))
				{
					?>
     				<script>
	 				alert('Password Updated');
	 				window.location="MyProfile.php";
	 				</script>
     				<?php
				}
			}
		}
		else
		{
				?>
     			<script>
	 			alert('Password Does Not Match');
	 			window.location="ChangePassword.php";
	 			</script>
     			<?php
		}
	}
	else
	{
		?>
     	<script>
	 	alert('Incorrect Old Password');
	 	window.location="ChangePassword.php";
	 	</script>
     	<?php
	}
}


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
  <table width="296" border="1" align="center">
    <tr>
      <td width="177">Old Password</td>
      <td width="103"><label>
        <input type="text" name="txt_oldpass" id="txt_oldpass" required="required" />
      </label></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label>
        <input type="password" name="txt_newpass" id="txt_newpass" required="required"/>
      </label></td>
    </tr>
    <tr>
      <td>Retype Password</td>
      <td><label>
        <input type="password" name="txt_repass" id="txt_repass" required="required"/>
      </label></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php include("Foot.php") ?>
