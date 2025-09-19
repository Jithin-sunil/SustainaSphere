<?php
include("../Assets/Connection/Connection.php");
if(isset($_GET['aid']))
{
	$upQry="update tbl_shop set shop_status=1 where shop_id='".$_GET['aid']."' ";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("Accepted");
		window.location="ViewShop.php";
		</script>
        <?php
	}
}

if(isset($_GET['rid']))
{
	$upQry="update tbl_shop set shop_status=2 where shop_id='".$_GET['rid']."' ";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("Rejected");
		window.location="ViewShop.php";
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
<h3>Shop List</h3>
<table width="254" border="1">
  <tr>
    <td width="22">Sl NO</td>
    <td width="22">Name</td>
    <td width="22">Details</td>
    <td width="22">Logo</td>
    <td width="22">Proof</td>
    <td width="22">Email</td>
    <td width="76">Action</td>
  </tr>
  <?php
	$i=0;
	$selQry="select * from tbl_shop where shop_status=0";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['shop_name'] ?></td>
    <td><?php echo $data['shop_details'] ?></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'] ?>" width="150" height="150"/></td>
   <td><img src="../Assets/Files/Shop/<?php echo $data['shop_proof'] ?>" width="150" height="150"/></td>
    <td><?php echo $data['shop_email'] ?></td>
    <td><a href="ViewShop.php?aid=<?php echo $data['shop_id']?>">Accept</a>
    <a href="ViewShop.php?rid=<?php echo $data['shop_id']?>">Reject</a></td>
  </tr>
  <?php 
	}
	?>
</table>
<p>Accept List</p>
<table width="200" border="1">
  <tr>
    <td>Sl NO</td>
    <td>Name</td>
    <td>Details</td>
    <td>Logo</td>
    <td>Proof</td>
    <td>Email</td>
    <td>Action</td>
  </tr>
  <?php
	$i=0;
	$selQry="select * from tbl_shop where shop_status=1";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['shop_name'] ?></td>
    <td><?php echo $data['shop_details'] ?></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'] ?>" width="150" height="150"/></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_proof'] ?>" width="150" height="150"/></td>
    <td><?php echo $data['shop_email'] ?></td>
    <td><a href="ViewShop.php?rid=<?php echo $data['shop_id']?>">Reject</a></td>
  </tr>
  <?php
	}
	?>
</table>
<p>Reject List</p>
<table width="200" border="1">
  <tr>
    <td>Sl NO</td>
    <td>Name</td>
    <td>Details</td>
    <td>Logo</td>
    <td>Proof</td>
    <td>Email</td>
    <td>Action</td>
  </tr>
  <?php
	$i=0;
	$selQry="select * from tbl_shop where shop_status=2";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['shop_name'] ?></td>
    <td><?php echo $data['shop_details'] ?></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'] ?>" width="150" height="150"/></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_proof'] ?>" width="150" height="150"/></td>
    <td><?php echo $data['shop_email'] ?></td>
    <td><a href="ViewShop.php?aid=<?php echo $data['shop_id']?>">Accept</a></td>
  </tr>
  <?php
	}
	?>
</table>
<p>&nbsp;</p>
<p>&nbsp;</p>
</body>
</html>