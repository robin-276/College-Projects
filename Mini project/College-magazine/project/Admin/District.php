<?php 
include('../Assets/Connection/Connection.php');
if(isset($_POST['submit']))
{
	$district=$_POST['dist'];
	$id=$_POST['did'];
	if($id=="")
	{
	$insqry="insert into tbl_district(dist_name)values('".$district."')";
	if($con->query($insqry))
	{
		?>
        <script>
		alert('Inserted');
		window.location="District.php";
		</script>
        <?php
	}
	}
	else
	{
		$updQry="update tbl_district set dist_name='".$district."' where dist_id=".$id;	
		if($con->query($updQry))
	{
		?>
        <script>
		alert('Editted');
		window.location="District.php";
		</script>
        <?php
	}
	}
}

if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where dist_id=".$_GET['did'];	
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Deleted');
		window.location="District.php";
		</script>
        <?php
	}
}

$did='';
$dname='';
if(isset($_GET['eid'])){
	$selEdit="select * from tbl_district where dist_id=".$_GET['eid'];
	$resEdit=$con->query($selEdit);
	$datEdit=$resEdit->fetch_assoc();
	$did=$datEdit['dist_id'];
	$dname=$datEdit['dist_name'];
}
?>
<?php include("Head.php") ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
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
<a href="District.php">District</a>
<form id="form1" name="form1" method="post" action="">
<input type="hidden" name="did" id="did" value="<?php echo $did ?>" >
  <table align="center">
    <tr>
      <td><b>District name</b></td>
      <td><label for="dist"></label>
      <input type="text" name="dist" id="dist" autocomplete="off" required="required" value="<?php echo $dname ?>" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="submit" id="submit" value="Submit" />        
        <input type="submit" name="clear" id="clear" value="Clear"
        ">
      </td>
    </tr>
  </table>
</form>
<br>
<table align="center">
  <tr>
    <td><b>Sl.No</b></td>
    <td><b>District</b></td>
    <td><b>Action</b></td>
  </tr>
  <?php
  $selqry="select * from tbl_district";
  $result=$con->query($selqry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	 $i++; 
   ?>
  <tr>
    <td><?php echo $i  ?> </td>
    <td><?php echo $data['dist_name']  ?></td>
    <td><a href="District.php?did=<?php echo $data['dist_id']?>">Delete</a> || <a href="District.php?eid=<?php echo $data['dist_id']?>">Edit</a></td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>
<?php  include("Foot.php")?>