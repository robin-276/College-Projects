<?php
 include('../Assets/Connection/connection.php');
 session_start();
 if(isset($_POST['Submit']))
 {
	 $name=$_POST['name'];
	 $email=$_POST['email'];
	 $pass=$_POST['pass'];
	 
	$photo=$_FILES['txt_photo']['name'];
	$path=$_FILES['txt_photo']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/Admin/'.$photo);
	
	 $id=$_POST['did'];
	 if($id=="")
	 {
	 $insqry="insert into tbl_admin(admin_photo,admin_name,admin_email,admin_pass)values('".$photo."','".$name."','".$email."','".$pass."')";
	 if($con->query($insqry))
	 {
		 ?>
         <script>
		 alert('Inserted');
		 window.location="AdminRegistration.php";
	     </script>
         <?php
	 }
 }
 else
  {
	   $updqry="update tbl_admin set admin_name='".$name."',admin_email='".$email."',admin_pass='".$pass."' where admin_id=".$id;
	   if($con->query($updqry))
	   {
		  ?>
         <script>
		 alert('Updated');
		 window.location="AdminRegistration.php";
	     </script>
         <?php 
	   }
  }
 }
 if(isset($_GET['did']))
 {
	$delqry="delete from tbl_admin where admin_id=".$_GET['did'];	
	if($con->query($delqry))
	{
		?>
        <script>
		alert('Deleted');
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
 }
$did='';
$adname='';
$ademail='';
if(isset($_GET['eid'])){
	$seledit="select * from tbl_admin where admin_id=".$_GET['eid'];
	$resedit=$con->query($seledit);
	$datedit=$resedit->fetch_assoc();
	$did=$datedit['admin_id'];
	$adname=$datedit['admin_name'];
	$ademail=$datedit['admin_email'];
}
?>
<?php include("Head.php") ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AdminRegistration</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    table {
        width: 80%;
        margin: 20px auto;
        border-collapse: collapse;
        background-color: #fff;
        box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
    }

    table th, table td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
    }

    table th {
        background-color: #f2f2f2;
        font-weight: bold;
    }

    input[type="text"], input[type="file"], textarea {
        width: 100%;
        padding: 8px;
        margin: 4px 0;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type="submit"] {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #218838;
    }

    .center {
        text-align: center;
    }

    img {
        width: 100px;
        height: auto;
        border-radius: 8px;
    }

    .form-container {
        width: 50%;
        margin: 20px auto;
        padding: 20px;
        background-color: #fff;
        box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        border-radius: 8px;
    }
</style>
</head>

<body>
<a href="Dashboard.php">Dashboard</a>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
<input type="hidden" name="did" id="did" value="<?php echo $did ?>" >
  <table align="center">
  <?php
	$sel="select * from tbl_admin";
	$result=$con->query($sel);
	$data=$result->fetch_assoc();
	?>
    <tr>
      <td align="center">Name</td>
      <td><label for="name"></label>
      <input type="text" name="name" id="name" autocomplete="off" required value="<?php echo $adname ?>" /></td>
    </tr>
    <tr>
      <td align="center">E-Mail</td>
      <td><label for="email"></label>
      <input type="text" name="email" id="email" required value="<?php echo $ademail ?>"/></td>
    </tr>
    <tr>
      <td align="center">Password</td>
      <td><label for="pass"></label>
      <input type="password" name="pass" id="pass" required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="Submit" id="Submit" value="Submit" />
        <input type="reset" name="Cancel" id="Cancel" value="Cancel" />
      </td>
    </tr>
  </table>
</form>
<br>
<table align="center">
  <tr>
    <td><b>Name</b></td>
    <td><b>Email</b></td>
    <td><b>Modify</b></td>
    
  </tr>
  <?php
  $selqry="select * from tbl_admin";
  $result=$con->query($selqry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	 $i++; 
   ?>
  <tr>
    <td><?php echo $i  ?> </td>
    <td><?php echo $data['admin_name']  ?></td>
    <td><a href="AdminRegistration.php?did=<?php echo $data['admin_id']?>">Delete</a> ||  <a href="AdminRegistration.php?eid=<?php echo $data['admin_id']?>">Edit</a>
    <?php
  }
  ?>
 </table>
</body>
</html>
<?php  include("Foot.php")?>