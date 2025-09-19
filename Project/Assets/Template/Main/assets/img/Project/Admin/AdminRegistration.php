<?php

include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	
	$insQry="insert into tbl_admin(admin_name,admin_password,admin_email)values('".$name."','".$password."','".$email."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Record Saved");
		window.location="AdminRegistration.php";
		</script>
        <?php
	}
}
if(isset($_GET['adm']))
{
	$delQry="delete from tbl_admin where admin_id='".$_GET['adm']."'";
	if($Con->query($delQry))
	{
		?>
        <script>
		alert ("data deleted");
		window.location="AdminRegistration.php";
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
  <table width="302" border="1">
    <tr>
      <td width="158">Name</td>
      <td width="128"><label for="txt_name"></label>
      <input type="name" name="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"  id="txt_name" placeholder="Enter Name" required/></td>  
    </tr>
    <tr>
      <td><p>Email</p></td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email"  placeholder="Enter Email" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  id="txt_password"  placeholder="Enter Password" required /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;  </p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="339" height="96" border="1">
    <tr>
      <td width="22">Sl no</td>
      <td width="46">Name</td>
      <td width="47">Email</td>
      <td width="78">Password</td>
      <td width="54">Action</td>
    </tr>
    <?php
	$i=0;
	       $selQry="select * from tbl_admin";
		  $row = $Con->query($selQry);
		  while($data=$row->fetch_assoc())
		  {
			  $i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['admin_name'] ?></td>
      <td><?php echo $data['admin_email']?></td>
      <td><?php echo $data['admin_password']?></td>
      <td><a href="AdminRegistration.php?adm=<?php echo $data['admin_id']?>">delete</a></td>
    </tr>
    <?php
		  }
		  ?>
  </table>
  <p>&nbsp;</p>
 
</form>
</body>
</html>