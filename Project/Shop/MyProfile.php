<?php
include("../Assets/Connection/Connection.php");

include("Head.php");
$selQry="select * from tbl_shop s inner join tbl_place p on s.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where shop_id='".$_SESSION['sid']."'";
$row=$Con->query($selQry);
$data=$row->fetch_assoc();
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
      <td colspan="2" align="center"><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'];?>" width="170" height="150"/></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data['shop_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['shop_email']?></td>
    </tr>
    <td>Contact</td>
      <td><?php echo $data['shop_contact']?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $data['district_name']?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $data['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
      <p><a href="EditProfile.php">Edit Profile</a></p>
      <p><a href="ChangePassword.php">Change Password</a></p></td>
    </tr>
  </table>
</form>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile</title>

  

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
    .profile-container {
      max-width: 500px;
      margin: 50px auto;
      background: #bbd6f1ff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .profile-img {
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 50%;
      border: 4px solid #dee2e6;
    }
    .profile-label {
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="profile-container text-center">
      <!-- Profile Image -->
      <img 
        src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" 
        alt="Shop Logo" 
        class="profile-img mb-3"
      />

      <!-- Shop Info Table -->
      <table class="table table-borderless text-start mt-4">
        <tr>
          <td class="profile-label"><i class="fas fa-store"></i> Name</td>
          <td><?php echo htmlspecialchars($data['shop_name']); ?></td>
        </tr>
        <tr>
          <td class="profile-label"><i class="fas fa-envelope"></i> Email</td>
          <td><?php echo htmlspecialchars($data['shop_email']); ?></td>
        </tr>
        <tr>
          <td class="profile-label"><i class="fas fa-phone-alt"></i> Contact</td>
          <td><?php echo htmlspecialchars($data['shop_contact']); ?></td>
        </tr>
        <tr>
          <td class="profile-label"><i class="fas fa-map-marker-alt"></i> District</td>
          <td><?php echo htmlspecialchars($data['district_name']); ?></td>
        </tr>
        <tr>
          <td class="profile-label"><i class="fas fa-location-dot"></i> Place</td>
          <td><?php echo htmlspecialchars($data['place_name']); ?></td>
        </tr>
      </table>

      <!-- Action Buttons -->
      <div class="mt-4 d-grid gap-2">
        <a href="EditProfile.php" class="btn btn-primary">
          <i class="fas fa-edit"></i> Edit Profile
        </a>
        <a href="ChangePassword.php" class="btn btn-warning">
          <i class="fas fa-key"></i> Change Password
        </a>
      </div>
    </div>
  </div>

  
</body>
</html>


<?php
include("Foot.php");
?>
