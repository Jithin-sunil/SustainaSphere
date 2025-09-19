<?php
include("Head.php");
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
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Change Password</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    rel="stylesheet" />

  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    crossorigin="anonymous" />

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .change-password-container {
      max-width: 450px;
      margin: 60px auto;
      padding: 30px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 18px rgba(0,0,0,0.1);
    }
    .form-icon {
      width: 35px;
      text-align: center;
      color: #007bff;
    }
    .btn-group {
      display: flex;
      justify-content: center;
      gap: 15px;
    }
  </style>

  <script>
    // Simple password confirmation check before form submit
    function validatePasswords() {
      const newPwd = document.getElementById('txt_newpswd').value;
      const confirmPwd = document.getElementById('txt_cnfrmpswd').value;
      if (newPwd !== confirmPwd) {
        alert('New Password and Confirm Password do not match!');
        return false;
      }
      return true;
    }
  </script>
</head>
<body>

<div class="container change-password-container">
  <h3 class="text-center mb-4"><i class="fas fa-key"></i> Change Password</h3>

  <form method="post" action="" onsubmit="return validatePasswords();">
    
    <div class="form-group row align-items-center">
      <label for="txt_crntpswd" class="col-sm-4 col-form-label">
        <i class="fas fa-lock form-icon"></i> Current Password
      </label>
      <div class="col-sm-8">
        <input
          type="password"
          name="txt_crntpswd"
          id="txt_crntpswd"
          class="form-control"
          placeholder="Current Password"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
          required />
      </div>
    </div>

    <div class="form-group row align-items-center">
      <label for="txt_newpswd" class="col-sm-4 col-form-label">
        <i class="fas fa-lock-open form-icon"></i> New Password
      </label>
      <div class="col-sm-8">
        <input
          type="password"
          name="txt_newpswd"
          id="txt_newpswd"
          class="form-control"
          placeholder="New Password"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
          required />
      </div>
    </div>

    <div class="form-group row align-items-center">
      <label for="txt_cnfrmpswd" class="col-sm-4 col-form-label">
        <i class="fas fa-check-circle form-icon"></i> Confirm Password
      </label>
      <div class="col-sm-8">
        <input
          type="password"
          name="txt_cnfrmpswd"
          id="txt_cnfrmpswd"
          class="form-control"
          placeholder="Confirm Password"
          pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
          title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 or more characters"
          required />
      </div>
    </div>

    <div class="btn-group mt-4">
      <button type="submit" name="changepassword" class="btn btn-primary px-4">
        <i class="fas fa-key"></i> Change Password
      </button>
      <button type="submit" name="cancel" class="btn btn-secondary px-4">
        <i class="fas fa-times"></i> Cancel
      </button>
    </div>

  </form>
</div>

<!-- Bootstrap JS & dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>
<?php
include("Foot.php");
?>