<?php

include("Head.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST['changepassword']))
{
    $oldPswd=$_POST['txt_currentpassword'];
    $newPswd=$_POST['txt_newpassword'];
    $confmPswd=$_POST['txt_conformpassword'];

    $selPswd="select * from tbl_shop where shop_id='".$_SESSION['sid']."'";
    $row=$Con->query($selPswd);
    $data=$row->fetch_assoc();
    $pswd=$data['shop_password'];
	
    if($pswd==$oldPswd)
    {
        if($newPswd==$confmPswd)
        {
            $updatepswd="update tbl_shop set shop_password='".$newPswd."' where shop_id='".$_SESSION['sid']."'";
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




<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
      <td><label for="txt_currentpassword"></label>
      <input type="text" name="txt_currentpassword" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_currentpassword"  placeholder="Current Password" required /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_newpassword"></label>
      <input type="text" name="txt_newpassword"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_newpassword"  placeholder="New Password" required /></td>
    </tr>
    <tr>
      <td>Conform Password</td>
      <td><label for="txt_conformpassword"></label>
      <input type="text" name="txt_conformpassword"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  id="txt_conformpassword"  placeholder="Conform Password" required /></td>
    </tr>
    <tr>
      <td colspan="2">
        <input name="changepassword" type="submit" id="changepassword" value="Change Password" />
        <input name="cancel" type="submit" id="cancel" value="Cancel" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Change Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h4 class="mb-0">Change Password</h4>
        </div>

        <div class="card-body">
          <form id="form1" name="form1" method="post" action="">

            <div class="mb-3">
              <label for="txt_currentpassword" class="form-label">Current Password</label>
              <input 
                type="password" 
                class="form-control" 
                id="txt_currentpassword" 
                name="txt_currentpassword" 
                placeholder="Enter current password" 
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" 
                required
              />
            </div>

            <div class="mb-3">
              <label for="txt_newpassword" class="form-label">New Password</label>
              <input 
                type="password" 
                class="form-control" 
                id="txt_newpassword" 
                name="txt_newpassword" 
                placeholder="Enter new password" 
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" 
                required
              />
            </div>

            <div class="mb-3">
              <label for="txt_conformpassword" class="form-label">Confirm Password</label>
              <input 
                type="password" 
                class="form-control" 
                id="txt_conformpassword" 
                name="txt_conformpassword" 
                placeholder="Confirm new password" 
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters" 
                required
              />
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" name="changepassword" id="changepassword" class="btn btn-success">
                Change Password
              </button>
              <button type="submit" name="cancel" id="cancel" class="btn btn-secondary">
                Cancel
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>


</body>
</html>

<?php
include("Foot.php");
?>