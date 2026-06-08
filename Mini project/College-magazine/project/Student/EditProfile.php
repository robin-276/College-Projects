<?php
include('../Assets/Connection/Connection.php');
session_start();

$selqry="select * from tbl_user where user_id='".$_SESSION['sid']."'";
$result=$con->query($selqry);
$data=$result->fetch_assoc();

if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_cont'];
	
	$up="update tbl_user set user_name='".$name."', user_email='".$email."', user_contact='".$contact."' where user_id='".$_SESSION['sid']."'";
	if($con->query($up))
	{
		?>
        <script>
		alert('Updated');
		window.location="MyProfile.php";
		</script>
        <?php
	}
}
$username='';
$useremail='';
$usercontact='';
if(isset($_GET['eid']))
{
	$selEdit="select * from tbl_user where user_id=".$_GET['eid'];
	$resEdit=$con->query($selEdit);
	$datEdit=$resEdit->fetch_assoc();
	$username=$datEdit['user_name'];
	$useremail=$datEdit['user_email'];
	$usercontact=$datEdit['user_contact'];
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
  <table width="200" border="1" align="center">
  <tr>
      <td colspan="2"><img src="../Assets/Files/User/<?php echo $data['user_photo'];?>" width="100%"></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><label>
        <input type="text" name="txt_name" required="required" value="<?php echo $data['user_name'] ?>" id="txt_name" />
      </label></td>
      
    </tr>
    <tr>
      <td>Email</td>
      <td><label>
        <input type="text" name="txt_email" required="required" value="<?php echo $data['user_email'] ?>" id="txt_email" />
      </label></td>
      
    </tr>
    <tr>
      <td>Contact</td>
      <td><label>
        <input type="text" name="txt_cont" autocomplete="off" pattern="[+0-9]{10,13}" required="required" value="<?php echo $data['user_contact'] ?>" id="txt_cont" />
      </label></td>
      
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <br>
  <table width="200" border="1" align="center">
  <tr>
    <td>SL NO</td>
    <td>Name</td>
    <td>Email</td>
    <td>Contact</td>
    <td>Action</td>
  </tr>
  <?php
  $i=0;
  $selqry="select * from tbl_user where user_id='".$_SESSION['sid']."'";
  $result=$con->query($selqry);
  while($data=$result->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo $data['user_name'];?></td>
    <td><?php echo $data['user_email'];?></td>
    <td><?php echo $data['user_contact'];?></td>
    <td><a href="Editprofile.php?eid=<?php echo $data['user_id'];?>">Edit</a></td>
  </tr>
  <?php
  }
  ?>
</table>

  
</form>
</body>
</html>
<?php include("Foot.php") ?>
