<option>select Place</option>
<?php
include("../Connection/Connection.php");

$selq="select * from tbl_place where dist_id='".$_GET['did']."'";
$result=$con->query($selq);
while($row=$result->fetch_assoc())
{
	?>
    <option value="<?php echo $row['place_id'] ?>"><?php echo $row['place_name'] ?></option>
    <?php
}
?>
