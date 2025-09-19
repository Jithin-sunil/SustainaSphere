<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
$SelQry="select * from tbl_user where user_id='".$_SESSION['uid']."'";
$result=$Con->query($SelQry);
$data=$result->fetch_assoc();
if(isset($_POST['update']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$address=$_POST['txt_add'];
	$upquery="update tbl_user set user_name='".$name."',user_email='".$email."',user_contact='".$contact."',user_address='".$address."'where user_id='".$_SESSION['uid']."'";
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
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['user_name']?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $data['user_email']?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['user_contact']?>" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_add"></label>
      <input type="text" name="txt_add" id="txt_add" value="<?php echo $data['user_address']?>" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input name="update" type="submit" id="update" value="update" />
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
  <title>Edit Profile</title>

  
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
    .edit-profile-container {
      max-width: 500px;
      margin: 50px auto;
      padding: 30px;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .form-icon {
      width: 35px;
      text-align: center;
      color: #007bff;
    }
  </style>
</head>
<body>

<div class="container edit-profile-container">
  <h3 class="mb-4 text-center"><i class="fas fa-user-edit"></i> Edit Profile</h3>

  <form method="post" action="">
    <div class="form-group row align-items-center">
      <label for="txt_name" class="col-sm-3 col-form-label">
        <i class="fas fa-user form-icon"></i> Name
      </label>
      <div class="col-sm-9">
        <input
          type="text"
          class="form-control"
          id="txt_name"
          name="txt_name"
          value="<?php echo htmlspecialchars($data['user_name']); ?>"
          required />
      </div>
    </div>

    <div class="form-group row align-items-center">
      <label for="txt_email" class="col-sm-3 col-form-label">
        <i class="fas fa-envelope form-icon"></i> Email
      </label>
      <div class="col-sm-9">
        <input
          type="email"
          class="form-control"
          id="txt_email"
          name="txt_email"
          value="<?php echo htmlspecialchars($data['user_email']); ?>"
          required />
      </div>
    </div>

    <div class="form-group row align-items-center">
      <label for="txt_contact" class="col-sm-3 col-form-label">
        <i class="fas fa-phone-alt form-icon"></i> Contact
      </label>
      <div class="col-sm-9">
        <input
          type="tel"
          class="form-control"
          id="txt_contact"
          name="txt_contact"
          value="<?php echo htmlspecialchars($data['user_contact']); ?>"
          pattern="[0-9+\-\s]{7,15}"
          placeholder="Enter your phone number"
          required />
      </div>
    </div>

    <div class="form-group row align-items-center">
      <label for="txt_add" class="col-sm-3 col-form-label">
        <i class="fas fa-home form-icon"></i> Address
      </label>
      <div class="col-sm-9">
        <input
          type="text"
          class="form-control"
          id="txt_add"
          name="txt_add"
          value="<?php echo htmlspecialchars($data['user_address']); ?>"
          required />
      </div>
    </div>

    <div class="text-center">
      <button type="submit" name="update" class="btn btn-primary px-5">
        <i class="fas fa-save"></i> Update
      </button>
    </div>
  </form>
</div>


<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js">
</script>
</body>
</html>
<?php
include("Foot.php");
?>