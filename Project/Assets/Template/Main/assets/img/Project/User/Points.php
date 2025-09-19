<?php
include("../Assets/Connection/Connection.php");
session_start(); 
$select = "SELECT SUM(point_value) AS total_points FROM tbl_point WHERE user_id = '".$_SESSION['uid']."' and point_status=1";

$row=$Con->query($select);
$data=$row->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>

<body>
<table align="center" border="1">
  <tr>
    <td>Total Points</td>
    <td>Action</td>
  </tr>
  <tr>
    <td><?php

echo $data['total_points'];

?></td>
    <td>
    
    <?php 
	if($data['total_points']>=50)
	{
		?>
          <a href="Redeem.php">Redeem Now</a>
        
        <?php
	}
	?>
  </td>

  </tr>
</table>


<table  border="1">
  <tr>
    <td>SI NO</td>
    <td>SHOPE DETAILS</td>
    <td>POINTS</td>
   
  </tr>
  <?php
  $i=0;
  $selQry=$selQry = "SELECT s.shop_id, s.shop_name, SUM(p.point_value) as total_points 
           FROM tbl_point p 
           INNER JOIN tbl_shop s ON p.shop_id = s.shop_id 
           WHERE p.user_id = '" . $_SESSION['uid'] . "' and  point_status=1
           GROUP BY s.shop_id, s.shop_name";

  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['shop_name']  ?>
   
    <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_count) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE shop_id = '" . $data["shop_id"] . "'";
        $result = $Con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
        ?>
        <p align="center" style="color:#F96; font-size:20px; margin: 0;">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                else { echo '<i class="far fa-star" style="color:#999"></i>'; }
            }
          ?>
        </p>
        <div style="text-align:center; font-size:12px; color:#555;">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
        
    </td>
    <td><?php echo $data['total_points']?></td>
  </tr>
  <?php
  }
  ?>
</table>


</body>
</html>