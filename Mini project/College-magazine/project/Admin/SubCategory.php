<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST['submit']))
 {
	 $category=$_POST['selcategory'];
	 $subcategory=$_POST['cat'];
	 $insqury="insert into tbl_subcat(subcat_name,cat_id)values('".$subcategory."','".$category."')";
	 if($con->query($insqury))
	 {
		 ?>
         <script>
		 alert('Inserted');
		 window.location="Subcategory.php";
		 </script>
<?php
	 }
 }
 if(isset($_GET["did"]))
{
	$delqury="delete from tbl_subcat where subcat_id=".$_GET['did'];
	if($con->query($delqury))
	 {
		 ?>
         <script>
		 alert('Deleted');
		 window.location="Subcategory.php";
		 </script>
		 <?php
	 }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Sub Category></title>
</head>

<body>
<a href="SubCategory.php">SubCategory</a>
<form id="form1" name="form1" method="post" action="">
<div align="center">
<p><h1><u>SubCategory</u></h1></p>
  <table width="258" border="1" align="center">
    <tr>
      <td>Category</td>
      <td>
      <select name="selcategory" id="selcategory">
      <option>--Select--</option>
      <?php
	  $sel="select * from tbl_cat";
	  $result=$con->query($sel);
	  while($data=$result->fetch_assoc())
	  {
		  ?>
       <option value="<?php echo $data["cat_id"];?>"><?php echo $data["cat_name"];?></option>
      <?php
	  }
	  ?>
      </select>
      </td>
      </tr>
      <tr>
       <td width="173">Sub Category</td>
      <td width="73"><label for="cat"></label>
      <input type="text" name="cat" id="cat" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="submit" id="submit" value="Submit" />
        <input type="submit" name="cancel" id="cancel" value="Cancel" />
     </td>
    </tr>
  </table>
  <p>&nbsp;</p>
  </div>
  <div align="center">
  <table width="200" border="1" align="center">
  <tr>
    <td>SL.NO;</td>
    <td>Category</td>
    <td>Subcategory</td>
    <td>value</td>
  </tr>
  <?php
  $disqry="select * from tbl_subcat s inner join tbl_cat c on s.cat_id=c.cat_id";
  $result=$con->query($disqry);
  $i=0;
  while($row=$result->fetch_assoc())
  {
	  $i++;
	  ?>
  
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['cat_name'];?></td>
    <td><?php echo $row['subcat_name'];?></td>

    <td><a href="Subcategory.php?did=<?php echo $row['subcat_id']?>">Delete</a>
  </tr>
  <?php
  }
 ?>
 </tr>
</table>
</div>
</form>
</body>
</html>