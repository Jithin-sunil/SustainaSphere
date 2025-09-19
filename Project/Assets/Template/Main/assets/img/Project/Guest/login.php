<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_login']))
{
	 $email=$_POST['txt_email'];
	 $password=$_POST['txt_password'];
	 
	 $seluser="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
   	$rowuser=$Con->query($seluser);
	 
     $seladmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	$rowadmin=$Con->query($seladmin);
		
	 $sel_shop="select * from tbl_shop where shop_email='".$email."' and shop_password='".$password."'";
	 $rowshop=$Con->query($sel_shop);
		
	 if($datauser=$rowuser->fetch_assoc())
	 {
		 $_SESSION['uid']=$datauser['user_id'];
		 $_SESSION['uname']=$datauser['user_name'];
		 header("location:../User/Homepage.php");
	 }
	 elseif($dataadmin=$rowadmin->fetch_assoc())
	 {
		 $_SESSION['aid']=$dataadmin['admin_id'];
		 $_SESSION['aname']=$dataadmin['admin_name'];
		 header("location:../Admin/Homepage.php");
	 }
	  elseif($datashop=$rowshop->fetch_assoc())
	 {
		 $_SESSION['sid']=$datashop['shop_id'];
		 $_SESSION['sname']=$datashop['shop_name'];
		 header("location:../Shop/Homepage.php");
	 }
	 
	 else
	 {
		 ?>
         <script>
		 alert("Invalid login");
		 window.location="login.php";
		 </script>
         <?php
	 }
}
?>

<!-- 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="300" height="247" border="1">
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input name="btn_login" type="submit" id="btn_login" value="Login" />
      </div></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center"><a href="Newuser.php">New User</a> /<a href="ShopReg.php">New Shop</a></div></td>
    </tr>
  </table>
</form>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login </title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6C63FF, #42E695);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .login-card {
      background-color: white;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 400px;
    }

    .form-control:focus {
      border-color: #6C63FF;
      box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
    }

    .form-label i {
      margin-right: 8px;
      color: #6C63FF;
    }

    .btn-primary {
      background-color: #6C63FF;
      border: none;
    }

    .btn-primary:hover {
      background-color: #594fd1;
    }

    .links a {
      color: #6C63FF;
      text-decoration: none;
    }

    .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3 class="text-center mb-4">Login </h3>
    <form method="post" action="">
      <div class="mb-3">
        <label for="txt_email" class="form-label"><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" class="form-control" name="txt_email" id="txt_email" placeholder="Enter your email" required>
      </div>

      <div class="mb-3">
        <label for="txt_password" class="form-label"><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" class="form-control" name="txt_password" id="txt_password" placeholder="Enter your password" required>
      </div>

      <div class="d-grid mb-3">
        <button type="submit" name="btn_login" id="btn_login" class="btn btn-primary">Login</button>
      </div>

      <div class="text-center links">
        <span>New here? <a href="Newuser.php">Register as User</a> / <a href="ShopReg.php">Register Shop</a></span>
      </div>
    </form>
  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
