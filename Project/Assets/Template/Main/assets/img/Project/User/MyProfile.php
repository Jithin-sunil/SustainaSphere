<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$selQry="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where user_id='".$_SESSION['uid']."'";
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
<form id="form1" name="form1" method="post" action="MyProfile.php">
  <table width="286" height="423" border="1">
    <tr>
      <td colspan="2" align="center"><img src="../Assets/Files/User/<?php echo $data['user_photo'];?>" width="197" height="155"/></td>
    </tr>
    <tr>
      <td width="172">Name</td>
      <td width="207"><?php echo $data['user_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['user_email']?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['user_contact']?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data['user_address']?></td>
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
  <meta charset="UTF-8">
  <title>My Profile</title>
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  
  <style>
    .profile-card {
      max-width: 500px;
      margin: 50px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
      background-color: #ffffff;
    }
    .profile-photo {
      width: 100%;
      object-fit: cover;
      height: 250px;
    }
    .profile-info td {
      padding: 10px;
      vertical-align: middle;
    }
    .profile-actions a {
      margin: 0 10px;
    }
  </style>
</head>
<body class="bg-light">

  <div class="card profile-card">
    <img src="../Assets/Files/User/<?php echo htmlspecialchars($data['user_photo']); ?>" 
         alt="User Photo" class="profile-photo">

    <div class="card-body">
      <h4 class="card-title text-center mb-4"><i class="fa-solid fa-user"></i> My Profile</h4>

      <table class="table profile-info">
        <tr>
          <td><i class="fa-solid fa-user"></i> Name</td>
          <td><?php echo htmlspecialchars($data['user_name']); ?></td>
        </tr>
        <tr>
          <td><i class="fa-solid fa-envelope"></i> Email</td>
          <td><?php echo htmlspecialchars($data['user_email']); ?></td>
        </tr>
        <tr>
          <td><i class="fa-solid fa-phone"></i> Contact</td>
          <td><?php echo htmlspecialchars($data['user_contact']); ?></td>
        </tr>
        <tr>
          <td><i class="fa-solid fa-location-dot"></i> Address</td>
          <td><?php echo htmlspecialchars($data['user_address']); ?></td>
        </tr>
        <tr>
          <td><i class="fa-solid fa-city"></i> District</td>
          <td><?php echo htmlspecialchars($data['district_name']); ?></td>
        </tr>
        <tr>
          <td><i class="fa-solid fa-map-pin"></i> Place</td>
          <td><?php echo htmlspecialchars($data['place_name']); ?></td>
        </tr>
      </table>

      <div class="text-center profile-actions mb-2">
        <a href="EditProfile.php" class="btn btn-primary">
          <i class="fa-solid fa-pen-to-square"></i> Edit Profile
        </a>
        <a href="ChangePassword.php" class="btn btn-warning">
          <i class="fa-solid fa-lock"></i> Change Password
        </a>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Foot.php");
?>