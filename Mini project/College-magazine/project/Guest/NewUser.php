<?php
include('../Assets/Connection/Connection.php');
 
if(isset($_POST['btn_submit']))
{
	$NAME=$_POST['txt_name'];
	$GENDER=$_POST['gender'];
	$dep=$_POST['txt_dep'];
	$CONTACT=$_POST['txt_contact'];
	$PASSWORD=$_POST['txt_password'];
	$photo=$_FILES['txt_photo']['name'];
	$path=$_FILES['txt_photo']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/User/'.$photo);
	
	$proof=$_FILES['txt_proof']['name'];
	$path1=$_FILES['txt_proof']['tmp_name'];
	move_uploaded_file($path1,'../Assets/Files/User/'.$proof);
	
	$EMAIL=$_POST['txt_email'];
	$sel="select * from tbl_user where user_email='".$EMAIL."'";
	$result=$con->query($sel);
	$data=$result->fetch_assoc();
	$email=$data['user_email'];
	
	if($email!=$EMAIL)
	{
		$insqry="insert into tbl_user(user_name,user_contact,user_gender,user_email,user_password,user_photo,user_proof,dep_id) values('".$NAME."','".$CONTACT."','".$GENDER."','".$EMAIL."','".$PASSWORD."','".$photo."','".$proof."','".$dep."')";
	if($con->query($insqry))
    {
	  ?>
      <script>
	  alert('Inserted');
	  window.location="NewUser.php";
	  </script> 
      <?php
	}
	}
	else
	{
		?>
      <script>
	  alert('Already Used');
	  window.location="NewUser.php";
	  </script> 
      <?php
	}
	

}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>

</head>

<body>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <div align="center">
    <table width="290" border="1">
      <tr>
        <td width="137">District</td>
        <td width="137">
        <select name="sel_dist" id="sel_dist" onChange="getPlace(this.value)">
      <option>--Select--</option>
      <?php
	  $seldis="select * from tbl_district";
	  $result=$con->query($seldis);
	  while($row=$result->fetch_assoc())
	  {
	  ?>
      <option value="<?php echo $row['dist_id'];?>"><?php echo $row['dist_name'];?></option>
      <?php
	  }
	  ?>
      </select></td>
      </tr>
      <tr>
        <td>Place</td>
        <td><select name="sel_place" id="sel_place">
      <option>--Select--</option>
      <?php
	  $seldis="select * from tbl_place";
	  $result=$con->query($seldis);
	  while($row=$result->fetch_assoc())
	  {
	  ?>
      <option value="<?php echo $row['place_id'];?>"><?php echo $row['place_name'];?></option>
      <?php
	  }
	  ?>
      </select></td>
      </tr>
      <tr>
        <td>Name</td>
        <td><label>
          <input type="text" name="txt_name" id="txt_name"  autocomplete="off" required/>
        </label></td>
      </tr>
      <td><div align="center">Department</div></td>
        <td><label for="txt_dep"></label>
          <select name="txt_dep" id="txt_dep">
            <option>--Select--</option>
            <?php
	  $sel="select *from tbl_department";
	  $result=$con->query($sel);
	  while($data=$result->fetch_assoc())
	  {
		  ?>
            <option value="<?php echo $data["dep_id"]?>"><?php echo $data["dep_name"]?></option>
            <?php
	  }
	  ?>
          </select>
        </label></td>
      <tr>
        <td>Gender</td>
        <td><label>
          <input type="radio" name="gender" id="btn_male" value="Male" /> Male
          <input type="radio" name="gender" id="btn_male" value="Female" />Female
        </label></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><label>
          <input type="text" name="txt_contact" id="txt_contact" autocomplete="off" pattern="[+0-9]{10,13}" required/>
        </label></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><label>
          <input type="text" name="txt_email" id="txt_email" autocomplete="off" pattern="[a-z0-9.@]" required />
        </label></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><label>
          <input type="password" name="txt_password" id="txt_password" required autocomplete="off" pattern="[0-9a-zA-Z!@#$%^&*]{8,}"/>
        </label></td>
      </tr>
      <tr>
        <td>Photo</td>
        <td><label>
          <input type="file" name="txt_photo" id="txt_photo" autocomplete="off" required/>
        </label></td>
      </tr>
      <tr>
        <td>Proof</td>
        <td> <input type="file" name="txt_proof" id="txt_proof" autocomplete="off" required/>
        </label></td>
      </tr>
      <tr>
        <td colspan="2"><div align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
          <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" />
        </div></td>
      </tr>
    </table>
  </div>






</form>
</body>
</html>
 <script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }

</script>