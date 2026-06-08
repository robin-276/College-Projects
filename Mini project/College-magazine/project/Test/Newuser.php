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
	$emval=$data['user_email'];
	
	if($emval!=$EMAIL)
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
<title>U</title>
<style>
        body{
            background:#f2f2f2;
            width: 500px;
            height: 20px;
            padding:130px;
            margin-left:420px;
            /* overflow: hidden; */
        }

        .table {
            
          width: 500px;
          height: 20px;
        }
        .form {
                display: flex;
                flex-direction: column;
                gap: 10px;
                background-color: #171717;
                border-radius: 25px;
                transition: 0.4s ease-in-out;
                padding:70px
                }

        .card {
        background-image: linear-gradient(163deg, #00ff75 0%, #3700ff 100%);
        border-radius: 22px;
        transition: all 0.3s;
        }

        .card2 {
        border-radius: 0;
        transition: all 0.2s;
        }

        .card2:hover {
        transform: scale(0.98);
        border-radius: 20px;
        }

        .card:hover {
        box-shadow: 0px 0px 30px 1px rgba(0, 255, 117, 0.3);
        }

        #heading {
        text-align: center;
        margin: 3em;
        color: rgb(255, 255, 255);
        font-size: 1.2em;
        }

        .field {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5em;
        border-radius: 25px;
        padding: 0.6em;
        border: none;
        outline: none;
        color: white;
        background-color: #171717;
        box-shadow: inset 2px 5px 10px rgb(5, 5, 5);
        }

        .input-icon {
        height: 1.3em;
        width: 1.3em;
        fill: white;
        }

        .input-field {
        background: none;
        border: none;
        outline: none;
        width: 100%;
        color: #d3d3d3;
        }

        .form .btn {
        display: flex;
        justify-content: center;
        flex-direction: row;
        margin-top: 2.5em;
        }

        .button1 {
        padding: 0.5em;
        padding-left: 1.1em;
        padding-right: 1.1em;
        border-radius: 5px;
        margin-right: 0.5em;
        border: none;
        outline: none;
        transition: 0.4s ease-in-out;
        background-color: #252525;
        color: white;
        }

        .button1:hover {
        background-color: black;
        color: white;
        }

        .button2 {
        padding: 0.5em;
        padding-left: 2.3em;
        padding-right: 2.3em;
        border-radius: 5px;
        border: none;
        outline: none;
        transition: 0.4s ease-in-out;
        background-color: #252525;
        color: white;
        }

        .button2:hover {
        background-color: black;
        color: white;
        }

        .button3 {
        margin-bottom: 3em;
        padding: 0.5em;
        border-radius: 5px;
        border: none;
        outline: none;
        transition: 0.4s ease-in-out;
        background-color: #252525;
        color: white;
        }

        .button3:hover {
        background-color: red;
        color: white;
        }
    </style>
</head>

<body>
<div class="card">
  <div class="card2">
    <form action="" method="post" class="form" enctype="multipart/form-data">
      <p id="heading" style="margin-top:-40px"><b>User Registeration</b></p>
      <div class="field" style="margin-top:-40px">
        District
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
          </select>
      </div> 
      <div class="field">   
        Place
        <select name="sel_place" id="sel_place">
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
          </select>
      </div>
      <div class="field">
        Name
          <label>
            <input type="text" name="txt_name" id="txt_name"  autocomplete="off" required/>
          </label>
        <div align="center">Department</div>
        <label for="txt_dep"></label>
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
        </label>
      </div>
      <div class="field">
        Gender
        <label>
          <input type="radio" name="gender" id="btn_male" value="Male" /> Male
          <input type="radio" name="gender" id="btn_male" value="Female" />Female
        </label>
      </div>
      <div class="field">
      Contact
        <svg
          viewBox="0 0 16 16"
          fill="currentColor"
          height="16"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
          class="input-icon"
        >
        </svg>
        <input
          type="text"
          class="input-field"
          name="txt_password"
          autocomplete="off"
          required 
          autocomplete="off" 
          pattern="[+0-9]{10,13}"
        />
      </div>
      <div class="field">
          
       Email
        <svg
          viewBox="0 0 16 16"
          fill="currentColor"
          height="16"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
          class="input-icon"
        >
        </svg>
        <input
          type="text"
          class="input-field"
          name="txt_email"
          autocomplete="off"
          placeholder="Email"
          required 
                  />
      </div>     
      <div class="field">

        Password
        <svg
          viewBox="0 0 16 16"
          fill="currentColor"
          height="16"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
          class="input-icon"
        >
        </svg>
        <input
          type="password"
          class="input-field"
          name="txt_password"
          autocomplete="off"
          required autocomplete="off"
          pattern="[0-9a-zA-Z!@#$%^&*]{8,}"
        />
      </div>        
      <div class="field">

        Photo
        <svg
          viewBox="0 0 16 16"
          fill="currentColor"
          height="16"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
          class="input-icon"
        >
        </svg>
        <input
          type="file"
          class="input-field"
          name="txt_photo"
          autocomplete="off"
        />
      </div>
      <div class="field">

         Proof
        <svg
          viewBox="0 0 16 16"
          fill="currentColor"
          height="16"
          width="16"
          xmlns="http://www.w3.org/2000/svg"
          class="input-icon"
        >
        </svg>
        <input
          type="file"
          class="input-field"
          name="txt_proof"
          autocomplete="off"
          required
        />
      </div>
      <div class="btn" style="margin-top:20px">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="button1">
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" class="button1"/>
        </div>
    </form>
  </div>
</div>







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