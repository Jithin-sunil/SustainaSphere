<?php
include("../Assets/Connection/Connection.php");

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

    <!-- Bootstrap CSS -->
    <link 
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" 
        rel="stylesheet">

    <!-- Font Awesome -->
    <link 
        rel="stylesheet" 
        href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" 
        crossorigin="anonymous" />

    <style>
        body {
            background-color: #f8f9fa;
        }

        .profile-card {
            max-width: 600px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .profile-image {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #007bff;
            margin-bottom: 20px;
        }

        .profile-info i {
            width: 25px;
            color: #007bff;
        }

        .action-links a {
            margin: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-card text-center">
        <!-- User Photo -->
        <img 
            src="../Assets/Files/User/<?php echo $data['user_photo']; ?>" 
            alt="User Photo" 
            class="profile-image">

        <!-- User Details -->
        <div class="profile-info text-left mt-4">
            <p><i class="fas fa-user"></i> <strong>Name:</strong> <?php echo htmlspecialchars($data['user_name']); ?></p>
            <p><i class="fas fa-envelope"></i> <strong>Email:</strong> <?php echo htmlspecialchars($data['user_email']); ?></p>
            <p><i class="fas fa-phone-alt"></i> <strong>Contact:</strong> <?php echo htmlspecialchars($data['user_contact']); ?></p>
            <p><i class="fas fa-map-marker-alt"></i> <strong>Address:</strong> <?php echo htmlspecialchars($data['user_address']); ?></p>
            <p><i class="fas fa-city"></i> <strong>District:</strong> <?php echo htmlspecialchars($data['district_name']); ?></p>
            <p><i class="fas fa-location-arrow"></i> <strong>Place:</strong> <?php echo htmlspecialchars($data['place_name']); ?></p>
        </div>

        <!-- Action Buttons -->
        <div class="action-links mt-4">
            <a href="EditProfile.php" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Profile
            </a>
            <a href="ChangePassword.php" class="btn btn-warning text-white">
                <i class="fas fa-key"></i> Change Password
            </a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script 
    src="https://code.jquery.com/jquery-3.5.1.slim.min.js">
</script>
<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>

<?php
include("Foot.php");
?>