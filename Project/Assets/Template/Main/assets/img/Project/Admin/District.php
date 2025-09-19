<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_sub']))
{
	$district=$_POST['txt_dist'];
	$insQry="insert into tbl_district(district_name)values('".$district."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("data inserted");
		window.location="District.php";
		</script>
        <?php
	}
}


if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where district_id='".$_GET['did']."'";
	if($Con->query($delQry))
	{
		?>
        <script>
		alert("data Deleted");
		window.location="District.php";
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
<form id="form1" name="form1" method="post" action="">
  <table width="259" border="1">
    <tr>
      <td width="164">District</td>
      <td width="79"><label for="txt_dist"></label>
      <input type="text" name="txt_dist" id="txt_dist" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_sub" id="btn_sub" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>District Name</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_district";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td><a href="District.php?did=<?php echo $data['district_id']?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
 
</form>
</body>
</html>
