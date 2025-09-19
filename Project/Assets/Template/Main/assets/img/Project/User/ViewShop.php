<?php
include("../Assets/Connection/Connection.php");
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
<table border="1">
<?php
$selQry="select * from tbl_shop s inner join tbl_place p on s.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id inner join tbl_category c on s.category_id=c.category_id where shop_id='".$_GET['id']."'";
$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
?>
  <tr>
 
    <td><img src="../Assets/Files/Shop/<?php echo $data['shop_logo'] ?>" width="100" height="100"/></td>
    <td><?php echo $data['shop_name']  ?></td>
    <td><?php echo $data['place_name']  ?>,<?php echo $data['district_name']  ?>,</td>
    <td><?php echo $data['category_name']  ?></td>
    <td><?php echo $data['shop_bio']  ?></td>
    <td><?php echo $data['shop_details']  ?></td>
    <td><?php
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
   <td><a href="RatingShop.php?id=<?php echo $data['shop_id']?>">Rate</a></td>
  </tr>
</table>
<br />
<table  border="1">
  <tr>
    <td>SI NO</td>
    <td>NAME</td>
    <td>PHOTO</td>
    <td>DETAILS</td>
    <td>Ratings</td>
    <td>ACTION</td>
  </tr>
  
   <?php
	$i=0;
	$selQry="select * from tbl_items where shop_id='".$_GET['id']."'";
	$row=$Con->query($selQry);
	while($datas=$row->fetch_assoc())
	{
		$i++;
		?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $datas['item_name'] ?></td>
    <td><img src="../Assets/Files/Shop/<?php echo $datas['item_photo'] ?>" width="100" height="100"/></td>
    <td><?php echo $datas['item_details'] ?></td>
    <td> <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(productrating_count) as avg_rate, COUNT(productrating_id) as count_rate FROM tbl_productrating WHERE item_id = '" . $datas["item_id"] . "'";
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
        </div></td>
    <td><a href="Rating.php?id=<?php echo $datas['item_id']?>&sid=<?php echo $data['shop_id']?>">Rate</td>
  </tr>
  <?php
	}
	?>
</table>

</body>
</html>