<?php
session_start();
include("../Assets/Connection/Connection.php");

if(isset($_POST['changepassword']))
{
    $oldPswd=$_POST['txt_crntpswd'];
    $newPswd=$_POST['txt_newpswd'];
    $confmPswd=$_POST['txt_cnfrmpswd'];

    $selPswd="select * from tbl_user where user_id='".$_SESSION['uid']."'";
    $row=$Con->query($selPswd);
    $data=$row->fetch_assoc();
    $pswd=$data['user_password'];
	
    if($pswd==$oldPswd)
    {
        if($newPswd==$confmPswd)
        {
            $updatepswd="update tbl_user set user_password='".$newPswd."' where user_id='".$_SESSION['uid']."'";
            if($Con->query($updatepswd))
            {
                ?>
                <script>
                        alert("password changed");
                        window.location="Myprofile.php";
                </script>
                <?php
            }
            else{
                  ?>
                <script>
                        alert("Error");
                        window.location="ChangePassword.php";
                </script>
                <?php
            }
        }
        else{
              ?>
                <script>
                        alert("not same");
                        window.location="ChangePassword.php";
                </script>
                <?php
		    }
    	}
	    else{
              ?>
                <script>
                        alert("not same");
                        window.location="ChangePassword.php";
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
      <td>Current Password</td>
      <td><label for="txt_old pass"></label>
      <input type="text" name="txt_crntpswd" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_crntpswd"  placeholder="Current Password" required/></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_new pass"></label>
      <input type="text" name="txt_newpswd" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_newpswd" placeholder="New Password"  required/></td>
    </tr>
    <tr>
      <td>Conform Password</td>
      <td><label for="txt_re typr pass"></label>
      <input type="text" name="txt_cnfrmpswd" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_cnfrmpswd"  placeholder="Conform Password" required/></td>
    </tr>
    <tr>
      <td colspan="2"><input name="changepassword" type="submit" id="changepassword" value="Change Password" />
      <input name="cancel" type="submit" id="cancel" value="Cancel" /></td>
    </tr>
  </table>
</form>
</body>
</html>