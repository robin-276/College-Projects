<?php
include('../Assets/Connection/Connection.php');

if(isset($_POST['btn_submit']))
{
	 $title=$_POST['txt_title'];
	 $photo=$_FILES['txt_photo']['name'];
	 $path=$_FILES['txt_photo']['tmp_name'];
	 move_uploaded_file($path,'../Assets/Files/Gallery/'.$photo);
	 
	 $description=$_POST['txt'];
	 $insqry="insert into tbl_gallery(gallery_title,gallery_photo,gallery_description)values('".$title."','".$photo."','".$description."')";
	 if($con->query($insqry))
	 {
		 ?>
         <script>
		 alert('Inserted');
		 window.location="Gallery.php";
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
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <table align="center">
  <tr>
      <td><b>Title</b></td>
      <td><label>
        <input type="text" name="txt_title" id="txt_title"  required="required"/>
      </label></td>
    </tr>
    <tr>
        <td><b>File</b></td>
        <td><label>
          <input type="file" name="txt_photo" id="txt_photo" required="required"/>
        </label></td>
      </tr>
    <tr>
      <td><b>Description</b></td>
      <td><label>
      <textarea name="txt" id="txt" cols="" rows="" required="required"></textarea>
      	</label></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  <br>
</form>
<br>
<table align="center">
  <tr>
  	<td><b>SL.NO</b></td>
    <td><b>Title</b></td>
    <td><b>Image</b></td>
    <td><b>Description</b></td>
    <td><b>Action</b></td>
    
  </tr>
  <?php
  $i=0;
  $selqry="select * from tbl_gallery";
  $result=$con->query($selqry);
  while($data=$result->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i?> </td>
    <td><?php echo $data['gallery_title'];?></td>
    <td><img src="../Assets/Files/Gallery/<?php echo $data['gallery_photo'];?>" width="100"></td>
    <td><?php echo $data['gallery_description'];?></td>
    <td><a href="Gallery.php?eid=<?php echo $data['gallery_id'];?>">Edit</a></td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>
<?php  include("Foot.php")?>
