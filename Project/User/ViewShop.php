<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>
<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shop Details</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- FontAwesome -->
  <link
    rel="stylesheet"
    href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    crossorigin="anonymous" />

  <style>
    body {
      background-color: #f8f9fa;
      padding: 2rem;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .shop-logo, .item-photo {
      width: 100px;
      height: 100px;
      object-fit: contain;
      border-radius: 8px;
      border: 1px solid #ddd;
      background-color: #fff;
    }
    .rating i {
      color: #f4c150;
      margin: 0 1px;
      font-size: 1.2rem;
    }
    .rating .far {
      color: #ccc;
    }
    .review-count {
      font-size: 0.85rem;
      color: #666;
      margin-left: 0.5rem;
    }
    .table thead th {
      vertical-align: middle;
    }
    .btn-rate {
      min-width: 80px;
    }
  </style>
</head>
<body>

<div class="container">

  <?php
    $selQry = "SELECT * FROM tbl_shop s 
               INNER JOIN tbl_place p ON s.place_id=p.place_id 
               INNER JOIN tbl_district d ON p.district_id=d.district_id 
               INNER JOIN tbl_category c ON s.category_id=c.category_id 
               WHERE shop_id='" . intval($_GET['id']) . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();

    // Fetch average rating and total reviews for shop
    $average_rating = 0;
    $total_review = 0;
    $query = "SELECT AVG(rating_count) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE shop_id = '" . intval($data["shop_id"]) . "'";
    $result = $Con->query($query)->fetch_assoc();
    if ($result['count_rate'] > 0) {
      $average_rating = $result['avg_rate'];
      $total_review = $result['count_rate'];
    }
  ?>

  <div class="card mb-5 shadow-sm">
    <div class="row g-0 align-items-center">
      <div class="col-md-3 text-center p-3">
        <img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" alt="Shop Logo" class="shop-logo img-fluid" />
      </div>
      <div class="col-md-9">
        <div class="card-body">
          <h3 class="card-title"><?php echo htmlspecialchars($data['shop_name']); ?></h3>
          <p class="mb-1"><strong>Location:</strong> <?php echo htmlspecialchars($data['place_name'] . ', ' . $data['district_name']); ?></p>
          <p class="mb-1"><strong>Category:</strong> <?php echo htmlspecialchars($data['category_name']); ?></p>
          <p class="mb-1"><strong>Bio:</strong> <?php echo htmlspecialchars($data['shop_bio']); ?></p>
          <p class="mb-3"><strong>Details:</strong> <?php echo nl2br(htmlspecialchars($data['shop_details'])); ?></p>

          <div class="d-flex align-items-center rating">
            <?php
              $full_stars = floor($average_rating);
              $decimal_part = $average_rating - $full_stars;
              for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) {
                  echo '<i class="fas fa-star"></i>';
                } elseif ($s == $full_stars + 1 && $decimal_part >= 0.25) {
                  echo '<i class="fas fa-star-half-alt"></i>';
                } else {
                  echo '<i class="far fa-star"></i>';
                }
              }
            ?>
            <span class="review-count"><?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?></span>
          </div>

          <a href="RatingShop.php?id=<?php echo $data['shop_id']; ?>" class="btn btn-primary btn-sm mt-3">
            <i class="fas fa-star"></i> Rate Shop
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Items Table -->
  <h4 class="mb-3">Items Available</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-secondary">
        <tr>
          <th>SI NO</th>
          <th>NAME</th>
          <th>PHOTO</th>
          <th>DETAILS</th>
          <th>Ratings</th>
          <th>ACTION</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;
          $selQry = "SELECT * FROM tbl_items WHERE shop_id='" . intval($_GET['id']) . "'";
          $row = $Con->query($selQry);
          while ($datas = $row->fetch_assoc()) {
            $i++;

            // Fetch average rating and total reviews for item
            $average_rating = 0;
            $total_review = 0;
            $query = "SELECT AVG(productrating_count) as avg_rate, COUNT(productrating_id) as count_rate FROM tbl_productrating WHERE item_id = '" . intval($datas["item_id"]) . "'";
            $result = $Con->query($query)->fetch_assoc();
            if ($result['count_rate'] > 0) {
              $average_rating = $result['avg_rate'];
              $total_review = $result['count_rate'];
            }
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($datas['item_name']); ?></td>
          <td>
            <img src="../Assets/Files/Shop/<?php echo htmlspecialchars($datas['item_photo']); ?>" alt="Item Photo" class="item-photo img-fluid" />
          </td>
          <td class="text-start"><?php echo nl2br(htmlspecialchars($datas['item_details'])); ?></td>
          <td>
            <div class="d-flex justify-content-center align-items-center rating">
              <?php
                $full_stars = floor($average_rating);
                $decimal_part = $average_rating - $full_stars;
                for ($s = 1; $s <= 5; $s++) {
                  if ($s <= $full_stars) {
                    echo '<i class="fas fa-star"></i>';
                  } elseif ($s == $full_stars + 1 && $decimal_part >= 0.25) {
                    echo '<i class="fas fa-star-half-alt"></i>';
                  } else {
                    echo '<i class="far fa-star"></i>';
                  }
                }
              ?>
              <span class="review-count"><?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?></span>
            </div>
          </td>
          <td>
            <a href="Rating.php?id=<?php echo $datas['item_id']; ?>&sid=<?php echo $data['shop_id']; ?>" class="btn btn-outline-primary btn-sm btn-rate">
              <i class="fas fa-star"></i> Rate
            </a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include("Foot.php");
?>