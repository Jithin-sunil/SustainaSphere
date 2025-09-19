<?php
include("../Assets/Connection/Connection.php");
session_start();
$selQry="select * from tbl_shop s inner join tbl_place p on s.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where shop_id='".$_SESSION['sid']."'";
$row=$Con->query($selQry);
$data=$row->fetch_assoc();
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
      <td colspan="2" align="center"><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'];?>" width="170" height="150"/></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data['shop_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['shop_email']?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $data['district_name']?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $data['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
      <p><a href="EditProfile.php">Edit Profile</a></p>
      <p><a href="ChangePassword.php">Change Password</a></p></td>
    </tr>
  </table>
</form>
</body>
</html>