<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Password=$_POST['txt_password'];
	
	$Photo=$_FILES['file_image']['name'];
	$path=$_FILES['file_image']['tmp_name'];
	move_uploaded_file($path,"../Assets/Files/User/".$Photo);
	
	$proof=$_FILES['file_proof']['name'];
	$path1=$_FILES['file_proof']['tmp_name'];
	move_uploaded_file($path1,"../Assets/Files/User/".$proof);
	
	$District=$_POST['sel_district'];
	$Place=$_POST['sel_place'];
	$Address=$_POST['txt_address'];
	$Contact=$_POST['txt_contact'];
	
	$insqry="insert into tbl_user(user_name,user_email,user_contact,user_address,place_id,user_proof,user_photo,user_password) values('".$name."','".$Email."','".$Contact."','".$Address."','".$Place."','".$proof."','".$Photo."','".$Password."')";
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
<!-- </!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="346" height="361" border="1" align="center">
    <tr>
      <td>Name </td>
      <td><label for="txt_name"></label>
      <input type="Name" name="txt_name"  title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" placeholder="Enter Name" required /></td>
    </tr>

    <tr>
      <td>Email</td>
      <td><input type="Email" name="txt_email" id="txt_email" placeholder="Enter Email" required /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password"  id="txt_password" placeholder="Enter Password" required /></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_image"></label>
      <input type="file" name="file_image" id="file_image" /></td>
    </tr>
    <tr>
      <td>Proof</td>
      <td><label for="file_proof"></label>
      <input type="file" name="file_proof" id="file_proof" /></td>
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
        <option>Select Place</option>	
      </select></td>
    </tr>
    <tr>
      <td>Address</td>
      <td> <textarea ="text" name="txt_address" id="txt_address" placeholder="Enter Address"  required/></textarea> </td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" pattern="[7-9]{1}[0-9]{9}" 
                title="Phone number with 7-9 and remaing 9 digit with 0-9" id="txt_contact" placeholder="Phone No" required/> </td>
    </tr>
    <tr>
      <td colspan="2"><p align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
         <input name="btn_cancel" type="button" id="btn_cancel" value="cancel" />
      </p></td>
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
<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>New User Registration</title>

<style type="text/css">
  body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to bottom right, #d4fc79, #96e6a1); /* soft green gradient */
    background-size: cover;
    background-repeat: no-repeat;
  }

  form {
    margin-top: 40px;
  }

  table {
    background-color: #ffffffcc; /* semi-transparent white */
    border-collapse: collapse;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    padding: 20px;
  }

  table td {
    padding: 12px 10px;
    font-size: 15px;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  input[type="file"],
  select,
  textarea {
    width: 95%;
    padding: 10px;
    border: 1px solid #a3c9a8;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s ease;
  }

  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="password"]:focus,
  select:focus,
  textarea:focus {
    border-color: #6aa84f;
    outline: none;
  }

  textarea {
    resize: vertical;
    height: 80px;
  }

  input[type="submit"],
  input[type="button"] {
    padding: 10px 25px;
    font-size: 15px;
    border: none;
    border-radius: 6px;
    background-color: #6aa84f;
    color: white;
    cursor: pointer;
    margin: 5px;
    transition: background-color 0.3s ease;
  }

  input[type="submit"]:hover,
  input[type="button"]:hover {
    background-color: #4f8a35;
  }

  p {
    margin: 0;
  }
</style>

</head>

<body>
  <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
    <table width="346" height="361" border="1" align="center">
      <tr>
        <td>Name </td>
        <td><label for="txt_name"></label>
        <input type="Name" name="txt_name"  title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" id="txt_name" placeholder="Enter Name" required /></td>
      </tr>

      <tr>
        <td>Email</td>
        <td><input type="Email" name="txt_email" id="txt_email" placeholder="Enter Email" required /></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><input type="password" name="txt_password"  id="txt_password" placeholder="Enter Password" required /></td>
      </tr>
      <tr>
        <td>Photo</td>
        <td><label for="file_image"></label>
        <input type="file" name="file_image" id="file_image" /></td>
      </tr>
      <tr>
        <td>Proof</td>
        <td><label for="file_proof"></label>
        <input type="file" name="file_proof" id="file_proof" /></td>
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
        </select></td>
      </tr>
      <tr>
        <td>Place</td>
        <td><label for="sel_place"></label>
          <select name="sel_place" id="sel_place">
          <option>Select Place</option>  
        </select></td>
      </tr>
      <tr>
        <td>Address</td>
        <td>
          <textarea name="txt_address" id="txt_address" placeholder="Enter Address" required></textarea>
        </td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><input type="text" name="txt_contact" pattern="[6-9]{1}[0-9]{9}" 
                  title="Phone number with 6-9 and remaining 9 digits with 0-9" id="txt_contact" placeholder="Phone No" required /> </td>
      </tr>
      <tr>
        <td colspan="2">
          <p align="center">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            <input name="btn_cancel" type="button" id="btn_cancel" value="Cancel" />
          </p>
        </td>
      </tr>
    </table>
  </form>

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
 -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>New User Registration | RateIt</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #6C6CE5, #88F7D9);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .form-control:focus, .form-select:focus {
      box-shadow: none;
      border-color: #4a9ff5;
    }
    .form-label i {
      margin-right: 5px;
      color: #4a9ff5;
    }
    .btn-primary {
      background-color: #4a9ff5;
      border: none;
    }
    .btn-primary:hover {
      background-color: #3a8de0;
    }
    .file-input-wrapper {
      position: relative;
    }
    .file-input-wrapper input[type="file"] {
      opacity: 0;
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      cursor: pointer;
    }
    .file-input-label {
      border: 1px solid #ced4da;
      border-radius: .25rem;
      display: inline-block;
      width: 100%;
      padding: .375rem .75rem;
      background-color: #fff;
    }
  </style>
</head>

<body>

  <div class="card w-100" style="max-width: 600px;">
    <div class="card-body p-4">
      <h3 class="card-title text-center mb-4">New User Registration</h3>
      <form action="" method="post" enctype="multipart/form-data" id="form1">

        <div class="mb-3 form-floating">
          <input type="text" class="form-control" id="txt_name" name="txt_name" 
            placeholder="Name" required pattern="^[A-Z][a-zA-Z ]*$" title="Must start with capital letter, only letters/spaces">
          <label for="txt_name"><i class="fa-solid fa-user"></i> Name</label>
        </div>

        <div class="mb-3 form-floating">
          <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="Email" required>
          <label for="txt_email"><i class="fa-solid fa-envelope"></i> Email</label>
        </div>

        <div class="mb-3 form-floating">
          <input type="password" class="form-control" id="txt_password" name="txt_password" placeholder="Password" required>
          <label for="txt_password"><i class="fa-solid fa-lock"></i> Password</label>
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-image"></i> Photo</label>
          <div class="file-input-wrapper">
            <label class="file-input-label">Choose a photo...</label>
            <input type="file" name="file_image" id="file_image" accept="image/*">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-file-circle-check"></i> Proof</label>
          <div class="file-input-wrapper">
            <label class="file-input-label">Choose a proof document...</label>
            <input type="file" name="file_proof" id="file_proof">
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <div class="form-floating">
              <select class="form-select" id="sel_district" name="sel_district" required onchange="getPlace(this.value)">
                <option value="">Select District</option>
                <?php
                  // your PHP to populate
                  $selQry = "select * from tbl_district";
                  $row = $Con->query($selQry);
                  while($data = $row->fetch_assoc()) {
                    echo "<option value='{$data['district_id']}'>{$data['district_name']}</option>";
                  }
                ?>
              </select>
              <label for="sel_district"><i class="fa-solid fa-map-marker-alt"></i> District</label>
            </div>
          </div>

          <div class="col-md-6 mb-3">
            <div class="form-floating">
              <select class="form-select" id="sel_place" name="sel_place" required>
                <option value="">Select Place</option>
              </select>
              <label for="sel_place"><i class="fa-solid fa-city"></i> Place</label>
            </div>
          </div>
        </div>

        <div class="mb-3 form-floating">
          <textarea class="form-control" id="txt_address" name="txt_address" placeholder="Address" required style="height: 80px;"></textarea>
          <label for="txt_address"><i class="fa-solid fa-location-dot"></i> Address</label>
        </div>

        <div class="mb-3 form-floating">
          <input type="text" class="form-control" id="txt_contact" name="txt_contact" placeholder="Contact Number" required
            pattern="[6-9]{1}[0-9]{9}"
            title="Phone number must start with 6–9 and be 10 digits">
          <label for="txt_contact"><i class="fa-solid fa-phone"></i> Contact</label>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary btn-lg">Register</button>
        </div>

      </form>
    </div>
  </div>

  <!-- jQuery (if needed for AJAX) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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
