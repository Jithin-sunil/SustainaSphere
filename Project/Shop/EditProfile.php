<?php
include("../Assets/Connection/Connection.php");

include("Head.php");
$SelQry="select * from tbl_shop where shop_id='".$_SESSION['sid']."'";
$result=$Con->query($SelQry);
$data=$result->fetch_assoc();
//echo $_SESSION['sid'];
if(isset($_POST['update']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
  $contact=$_POST['txt_contact'];
	$upquery="update tbl_shop set shop_name='".$name."',shop_email='".$email."', shop_contact='".$contact."'where shop_id='".$_SESSION['sid']."'";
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
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['shop_name']?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $data['shop_email']?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['shop_contact']?>" /></td>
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
  <meta charset="UTF-8">
  <title>Shop Details Update</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
          <h5 class="mb-0">Update Shop Details</h5>
        </div>

        <div class="card-body">
          <form id="form1" name="form1" method="post" action="">

            <div class="mb-3">
              <label for="txt_name" class="form-label">Shop Name</label>
              <input type="text" class="form-control" name="txt_name" id="txt_name" 
                     value="<?php echo $data['shop_name']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="txt_email" class="form-label">Email</label>
              <input type="email" class="form-control" name="txt_email" id="txt_email" 
                     value="<?php echo $data['shop_email']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="txt_name" class="form-label">Contact</label>
              <input type="text" class="form-control" name="txt_contact" id="txt_contact" 
                     value="<?php echo $data['shop_contact']; ?>" required>
            </div>

           

            <div class="text-center">
              <button type="submit" name="update" id="update" class="btn btn-success">Update</button>
            </div>

          </form>
        </div>

      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
include("Foot.php");
?>