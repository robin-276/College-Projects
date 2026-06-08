<?php 
include('../Assets/Connection/Connection.php');
if(isset($_POST['btn_submit']))
{
	
	
	
	
	$category=$_POST['txt_cat'];
	
	$id=$_POST['did'];
	if($id=="")
	{
		
				$insqry="insert into tbl_cat(cat_name)values('".$category."')";
				if($con->query($insqry))
				{
	?>
       				<script>
							alert('Inserted');
							window.location='Category.php';
					</script>
        <?php
				}
	}
	else
	{
		$updQry="update tbl_cat set cat_name='".$category."' where cat_id=".$id;	
		if($con->query($updQry))
	{
		?>
        <script>
		alert('Editted');
		window.location="Category.php";
		</script>
        <?php
	}
		
	}
	
	
	
	
}


if(isset($_GET['did']))
{
	$delqry="delete from tbl_cat where cat_id=".$_GET['did'];
	if($con->query($delqry))
	{
		?>
       <script>
		alert('Deleted');
		window.location='Category.php';
		</script>
        <?php	
	}
}




$catID='';
$catName='';
if(isset($_GET['eid'])){
	$selEdit="select * from tbl_cat where cat_id=".$_GET['eid'];
	$resEdit=$con->query($selEdit);
	$datEdit=$resEdit->fetch_assoc();
	$catID=$datEdit['cat_id'];
	$catName=$datEdit['cat_name'];
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Category</title>
</head>

<body>
<a href="Category.php">Category</a>
<form id="form1" name="form1" method="post" action="">
<input type="hidden" name="did" id="did" value="<?php echo $catID ?>" >
  <table width="200" border="1" align="center">
    <tr>
      <td>Category</td>
      <td><label for="cat"></label>
      <input type="text" name="txt_cat" id="cat" value="<?php echo $catName ?>"" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
<br>
<br>
<table width="200" border="1" align="center">
  <tr>
    <td>SL.NO</td>
    <td>Category</td>
    <td>Action</td>
  </tr>
  <?php
  $selQry="select * from tbl_cat";
  $result=$con->query($selQry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i ?> </td>
    <td><?php echo $data['cat_name'] ?></td>
    <td><a href="Category.php?did=<?php echo $data['cat_id'] ?>">Delete</a>/<a href="Category.php?eid=<?php echo $data['cat_id'] ?>">Edit</a></td>
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>