

<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{ 
   $Name=$_POST['txt_name'];
   $Details=$_POST['txt_details'];
   $Bio=$_POST['txt_bio'];
   $Password=$_POST['txt_pswd'];
   $email=$_POST['txt_email'];
   $contact = $_POST['txt_contact'];
   
    $Logo=$_FILES['file_logo']['name'];
	$path=$_FILES['file_logo']['tmp_name'];
	move_uploaded_file($path,"../Assets/Files/Shop/".$Logo);
	
	
	$proof=$_FILES['file_proof']['name'];
	$path1=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($path1,"../Assets/Files/Shop/".$proof);
	

	
	$Category=$_POST['sel_category'];
	$District=$_POST['sel_district'];
	$Place=$_POST['sel_place'];
	$insqry="insert into tbl_shop(shop_name,shop_details,shop_bio,shop_logo,category_id,place_id,shop_password,shop_email,shop_proof,shop_contact) values('".$Name."','".$Details."','".$Bio."','".$Logo."','".$Category."','".$Place."','".$Password."','".$email."','".$proof."','".$contact."')";
	if($Con->query($insqry))
	{
		?>
          <script>
		  alert("Registerd");
		  window.location="Newuser.php";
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
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="name" name="txt_name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" placeholder="Enter Name" required /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="Email" name="txt_email" id="txt_email" placeholder="Enter Email" required /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
        title="Phone number with 6-9 and remaing 9 digit with 0-9" id="txt_contact" placeholder="Phone No" required/></td>
    </tr>
    <tr>
      <td>Details</td>
      <td><label for="txt_details"></label>
      <textarea name="txt_details" id="txt_details" placeholder="Enter Details" required cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td>Bio</td>
      <td><label for="txt_bio"></label>
      <input type="Bio" name="txt_bio" id="txt_bio" placeholder="Enter Bio"required /></td>
    </tr>
    <tr>
      <td>Logo</td>
      <td><label for="txt_logo"></label>
      <input type="file" name="file_logo" id="file_logo" /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td>
      <input type="file" name="file_proof" id="file_proof" /></td>
    </tr>
    <tr>
      <td>Category</td>
      <td><label for="sel_category"></label>
        <select name="sel_category" id="sel_category">
      <?php
        
		$selQry="select * from tbl_category";
		$row=$Con->query($selQry);
		while($data=$row->fetch_assoc())
		{
			
			?>
            
	<option value="<?php echo $data['category_id']?>"><?php echo $data['category_name'] ?></option>
    
    <?php
		}
		?>
      </select></td>
    </tr>
   <tr>
      <td>District</td>
      <td><label for="sel_district"></label>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)">
        <option>Select District</option>
        <?php
        
		$selQry="select * from tbl_district";
		$row=$Con->query($selQry);
		while($data=$row->fetch_assoc())
		{
			
			?>
            
	<option value="<?php echo $data['district_id']?>"><?php echo $data['district_name'] ?></option>
    
    <?php
		}
		?>
        
	  </select>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="sel_place"></label>
        <select name="sel_place" id="sel_place">
      </select></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pswd"></label>
      <input type="text" name="txt_pswd" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" id="txt_pswd" placeholder="Enter Password" required/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script> 


<script>
    function getPlace(did) 
    {

        $.ajax({
        url:"../Assets/Ajaxpages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#sel_place").html(html);
        }
        });
    }
</script> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shop Registration | RateIt</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #83a4d4, #b6fbff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', sans-serif;
    }

    .form-container {
      background-color: white;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 750px;
    }

    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.2);
    }

    .form-label i {
      margin-right: 8px;
      color: #007bff;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
    }

    textarea {
      resize: vertical;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h3 class="text-center mb-4">Register Your Shop</h3>
    <form method="post" enctype="multipart/form-data">
      <div class="row g-3">

        <div class="col-md-6">
          <label for="txt_name" class="form-label"><i class="fa fa-user"></i> Name</label>
          <input type="text" name="txt_name" class="form-control" id="txt_name" placeholder="Enter Name" required pattern="^[A-Z]+[a-zA-Z ]*$" title="Start with a capital letter. Only letters and spaces allowed." />
        </div>

        <div class="col-md-6">
          <label for="txt_email" class="form-label"><i class="fa fa-envelope"></i> Email</label>
          <input type="email" name="txt_email" class="form-control" placeholder="Enter Email" required />
        </div>

        <div class="col-md-6">
          <label for="txt_contact" class="form-label"><i class="fa-solid fa-phone"></i> Contact</label>
          <input type="text" name="txt_contact" class="form-control"  placeholder="Enter Contact" required />
        </div>

        <div class="col-md-12">
          <label for="txt_details" class="form-label"><i class="fa fa-info-circle"></i> Details</label>
          <textarea name="txt_details" class="form-control" id="txt_details" rows="3" placeholder="Describe your shop or services..." required></textarea>
        </div>

        <div class="col-md-6">
          <label for="txt_bio" class="form-label"><i class="fa fa-pen-nib"></i> Bio</label>
          <input type="text" name="txt_bio" class="form-control" id="txt_bio" placeholder="Short Bio" required />
        </div>

        <div class="col-md-6">
          <label for="file_logo" class="form-label"><i class="fa fa-image"></i> Shop Logo</label>
          <input type="file" name="file_logo" class="form-control" id="file_logo" />
        </div>

        <div class="col-md-6">
          <label for="file_proof" class="form-label"><i class="fa fa-file-alt"></i> Proof Document</label>
          <input type="file" name="file_proof" class="form-control" id="file_proof" />
        </div>

        <div class="col-md-6">
          <label for="sel_category" class="form-label"><i class="fa fa-tags"></i> Category</label>
          <select name="sel_category" class="form-select" id="sel_category" required>
            <option value="">Select Category</option>
            <?php
            $selQry="select * from tbl_category";
            $row=$Con->query($selQry);
            while($data=$row->fetch_assoc()) {
            ?>
              <option value="<?php echo $data['category_id']?>"><?php echo $data['category_name'] ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label for="sel_district" class="form-label"><i class="fa fa-map-marker-alt"></i> District</label>
          <select name="sel_district" class="form-select" id="sel_district" onchange="getPlace(this.value)" required>
            <option value="">Select District</option>
            <?php
            $selQry="select * from tbl_district";
            $row=$Con->query($selQry);
            while($data=$row->fetch_assoc()) {
            ?>
              <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name'] ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label for="sel_place" class="form-label"><i class="fa fa-map-pin"></i> Place</label>
          <select name="sel_place" class="form-select" id="sel_place" required>
            <option value="">Select Place</option>
          </select>
        </div>

        <div class="col-md-6">
          <label for="txt_pswd" class="form-label"><i class="fa fa-lock"></i> Password</label>
          <input type="password" name="txt_pswd" class="form-control" id="txt_pswd"
                 pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                 title="Must contain at least one number, one uppercase and lowercase letter, and at least 8 characters."
                 placeholder="Enter Password" required />
        </div>

        <div class="col-12 text-center mt-4">
          <button type="submit" name="btn_submit" class="btn btn-primary px-4"><i class="fa fa-paper-plane"></i> Submit</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- jQuery (for AJAX) -->
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getPlace(did) {
      $.ajax({
        url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
        success: function(html) {
          $("#sel_place").html(html);
        }
      });
    }
  </script>
</body>
</html>
