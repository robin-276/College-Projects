<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST['submit']))
{ 
 $place=$_POST['txt_place'];
 $district=$_POST["dist"];
 $insqry="insert into tbl_place(place_name,dist_id)values('".$place."','".$district."')";
 if($con->query($insqry))
 {
	 ?>
     <script>
	 alert('Inserted');
	 window.location="Place.php";
	 </script>
     <?php
  }
}
if(isset($_GET['did']))
{
$delqry="delete from tbl_place where place_id=".$_GET['did'];
if($con->query($delqry))
 {
	 ?>
     <script>
	 alert('Deleted');
	 window.location="Place.php";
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
<title>Place</title>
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
<a href="Place.php">Place</a>
<form id="form1" name="form1" method="post" action="">
<h1 align="center"><u>Place</u></h1>
 <table align="center">
    <tr>
      <td><b>District</b></td>
      <td><label for="txt_place"></label>
      <select name="dist" id="dist">
      <option>--Select--</option>
      <?php
	  $sel="select *from tbl_district";
	  $result=$con->query($sel);
	  while($data=$result->fetch_assoc())
	  {
		  ?>
       <option value="<?php echo $data["dist_id"]?>"><?php echo $data["dist_name"]?></option>
       <?php
	  }
	  ?>
      </select>
      </td>
      </tr>
      <tr>
       <td><b>Place Name</b></td>
      <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" required="required"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="submit" id="submit" value="Submit" />        
        <input type="reset" name="clear" id="clear" value="Clear">
      </td>
    </tr>
  </table>
  <br>
</form>
<br>
<table align="center">
  <tr>
    <td><b>SL.No</b></td>
    <td><b>District</b></td>
    <td><b>Place</b></td>
    <td><b>Value</b></td>
  </tr>
  <?php
  $selqry="select * from tbl_place p inner join tbl_district d on d.dist_id=p.dist_id";
  $result=$con->query($selqry);
  $i=0;
  while($row=$result->fetch_assoc())
  {
	  $i++;
	  ?>
  
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['dist_name'];?></td>
    <td><?php echo $row['place_name'];?></td>

    <td><a href="Place.php?did=<?php echo $row['place_id']?>">Delete</a>
  </tr>
  <?php
  }
 ?>
</table>
</body>
</html>
<?php  include("Foot.php")?>