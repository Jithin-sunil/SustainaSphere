<?php
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="200" border="1">
  <tr>
    <td>Welcome :: <?php echo $_SESSION["aname"]?></td>
  </tr>
  <tr>
    <td><a href="AdminRegistration.php">AdminRegistration</a></td>
  </tr>
  <tr>
    <td><a href="Category.php">Category</a></td>
  </tr>
  <tr>
    <td><a href="District.php">District</a></td>
  </tr>
  <tr>
    <td><a href="place.php">Place</a></td>
  </tr>
  <tr>
    <td><a href="ViewComplaints.php">View Complaints</a></td>
  </tr>
  <tr>
    <td><a href="ViewShop.php">View Shop</a></td>
  </tr>
 
</table>
<p>&nbsp;</p>
</body>
</html>