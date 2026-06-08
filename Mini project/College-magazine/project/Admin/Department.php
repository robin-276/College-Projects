<?php 
include('../Assets/Connection/Connection.php');
if(isset($_POST['btn_submit']))
{
	$department=$_POST['txt_dep'];
	$id=$_POST['did'];
	if($id=="")
	{
	$insqry="insert into tbl_department(dep_name)values('".$department."')";
	if($con->query($insqry))
	{
		?>
        <script>
		alert('Inserted');
		window.location="Department.php";
		</script>
        <?php
	}
	}
else
{
$updqry="update tbl_department set dep_name='".$department."' where dep_id=".$id;
if($con->query($updqry))
	{
		?>
        <script>
		alert('Edi+ted');
		window.location="Department.php";
		</script>
        <?php
	}
	}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_department where dep_id=".$_GET['did'];	
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Deleted');
		window.location="Department.php";
		</script>
       <?php
	}
}
$did='';
$depname='';
if(isset($_GET['eid'])){
	$seledit="select * from tbl_department where dep_id=".$_GET['eid'];
	$resedit=$con->query($seledit);
	$datedit=$resedit->fetch_assoc();
	$did=$datedit['dep_id'];
	$depname=$datedit['dep_name'];
}
?>
<?php include("Head.php") ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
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
<form id="form1" name="form1" method="post" action="">
<input type="hidden" name="did" id="did" value="<?php echo $did ?>" >
  <table align="center">
    <tr>
      <td><b>Department</b></td>
      <td><label>
        <input type="text" name="txt_dep" id="txt_dep" autocomplete="off" required="required" value="<?php echo $depname ?>" />
      </label></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        <input type="submit" name="btn_clear" id="btn_clear" value="Clear" />
      </td>
    </tr>
  </table>
</form>
<br>
<table align="center">
  <tr>
    <td><b>Id</b></td>
    <td><b>Name</b></td>
    <td><b>Action</b></td>
  </tr>
  <?php
  $selqry="select * from tbl_department";
  $result=$con->query($selqry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	 $i++; 
   ?>
  <tr>
    <td><?php echo $i  ?> </td>
    <td><?php echo $data['dep_name']  ?></td>
    <td><a href="Department.php?did=<?php echo $data['dep_id']?>">Delete</a> || <a href="Department.php?eid=<?php echo $data['dep_id']?>">Edit</a>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>
<?php  include("Foot.php")?>