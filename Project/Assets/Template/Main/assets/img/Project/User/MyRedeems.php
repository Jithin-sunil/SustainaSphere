<?php
include("../Assets/Connection/Connection.php");
session_start();

$user_id = $_SESSION['uid'];


$query = "SELECT *
          FROM tbl_redeem r
         
          WHERE r.user_id = '$user_id'
          ORDER BY r.redeem_date DESC";

$res = $Con->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>My Redeems</title>
   <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>
<body>

<h2>My Redeemed Discounts</h2>

<table border="1">
    <tr>
        <th>Sl.No</th>
        <th>Redeem Code</th>
     
        <th>Redeem Date</th>
        <th>Expiry Date</th>
    </tr>

    <?php
    $i = 0;
    
        while ($data = $res->fetch_assoc()) {
            $i++;
			?>
           <tr>
            <td><?php echo $i ?></td>
            <td> <?php echo $data['redeem_code']?></td>
          
            <td><?php echo $data['redeem_date']?></td>
            <td><?php echo $data['redeem_expirydate']?></td>
            </tr>
      <?php
	     }
    ?>
</table>

</body>
</html>
