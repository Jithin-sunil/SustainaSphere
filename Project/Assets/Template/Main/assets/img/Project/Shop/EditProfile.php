<?php
include("../Assets/Connection/Connection.php");
session_start();
$SelQry="select * from tbl_shop where shop_id='".$_SESSION['sid']."'";
$result=$Con->query($SelQry);
$data=$result->fetch_assoc();
//echo $_SESSION['sid'];
if(isset($_POST['update']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$upquery="update tbl_shop set shop_name='".$name."',shop_email='".$email."' where shop_id='".$_SESSION['sid']."'";
	if($Con->query($upquery))
	{
		?>
        <script>
		alert("Updated");
		window.location="MyProfile.php";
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
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['shop_name']?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $data['shop_email']?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input name="update" type="submit" id="update" value="update" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>