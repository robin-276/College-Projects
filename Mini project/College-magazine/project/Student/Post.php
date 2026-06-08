<?php
include('../Assets/Connection/Connection.php');
session_start();
if(isset($_POST['btn_submit']))
{
	 $title=$_POST['txt_title'];
	 $description=$_POST['txt_des'];
	 $photo=$_FILES['txt_photo']['name'];
	 $path=$_FILES['txt_photo']['tmp_name'];
	 move_uploaded_file($path,'../Assets/Files/userpost/'.$photo);
	 $insqry="insert into tbl_post(post_title,post_description,post_photo)values('".$title."','".$description."','".$photo."')";
	 if($con->query($insqry))
	 {
		 ?>
         <script>
		 alert('Inserted');
		 window.location="Post.php";
	     </script>
         <?php
	 }
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_post where post_id=".$_GET['did'];	
	if($con->query($delQry))
	{
		?>
        <script>
		alert('Deleted');
		window.location="Post.php";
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
 <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <table width="200" height="200" border="1" align="center">
    <tr>
      <td>Title</td>
      <td><label>
        <input type="text" name="txt_title" id="txt_title" required/>
      </label></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><label>
        <textarea name="txt_des" id="txt_des" cols="45" rows="5" required></textarea>
      </label></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label>
        <input type="file" name="txt_photo" id="txt_photo" required/>
      </label></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
<br>
<table width="200" border="1" align="center">
  <tr>
    <td>Sl.No</td>
    <td>Title</td>
    <td>Photo</td>
    <td>Description</td>
    <td>Action</td>
  </tr>
  <tr>
    <?php
  $i=0;
  $selqry="select * from tbl_post";
  $result=$con->query($selqry);
  while($data=$result->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i?> </td>
    <td><?php echo $data['post_title'];?></td>
    <td><img src="../Assets/Files/userpost/<?php echo $data['post_photo'];?>" width="100"></td>
    <td><?php echo $data['post_description'];?></td>
    <td><a href="Post.php?did=<?php echo $data['post_id'];?>">Delete</a></td>
    
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>
<?php include("Foot.php") ?>
