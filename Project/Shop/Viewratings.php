<?php
include("../Assets/Connection/Connection.php");

include("Head.php");
?>
<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    xintegrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
<title>Untitled Document</title>
</head>

<body>
<table  border="1">
  <tr>
    <td>SI No</td>
    <td>User Details</td>
    <td><p>Rating</p></td>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_rating r inner join tbl_user u on r.user_id=u.user_id where shop_id='".$_SESSION['sid']."'";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i?></td>
    <td><?php echo $data['user_name']?></td>
    <td>
    <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_count) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE shop_id = '" . $_SESSION["sid"] . "'";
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
  <title>User Ratings</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  
  <!-- FontAwesome -->
  <link
    rel="stylesheet"
    href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    crossorigin="anonymous"
  />
  
  <style>
    .star-rating i {
      color: #FFC107; /* Bootstrap warning color for stars */
      font-size: 1.25rem;
    }
    .star-rating .empty-star {
      color: #ddd;
    }
  </style>
</head>
<body>

<div class="container my-5">

  <h3 class="mb-4 text-center">User Ratings</h3>

  <?php
    // Fetch average rating & total reviews once
    $avgQuery = "SELECT AVG(rating_count) AS avg_rate, COUNT(rating_id) AS count_rate FROM tbl_rating WHERE shop_id='" . $_SESSION['sid'] . "'";
    $avgResult = $Con->query($avgQuery)->fetch_assoc();
    $average_rating = $avgResult['avg_rate'] ?? 0;
    $total_review = $avgResult['count_rate'] ?? 0;
  ?>

  <!-- Overall Rating Summary -->
  <div class="text-center mb-4">
    <div class="star-rating mb-1">
      <?php
        $full_stars = floor($average_rating);
        $decimal_part = $average_rating - $full_stars;
        for ($s = 1; $s <= 5; $s++) {
          if ($s <= $full_stars) {
            echo '<i class="fas fa-star"></i>';
          } else if ($s == $full_stars + 1 && $decimal_part >= 0.25) {
            echo '<i class="fas fa-star-half-alt"></i>';
          } else {
            echo '<i class="far fa-star empty-star"></i>';
          }
        }
      ?>
    </div>
    <div class="fs-5 text-muted">
      <?php echo number_format($average_rating, 1) . " (" . $total_review . " reviews)"; ?>
    </div>
  </div>

  <!-- Ratings Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th scope="col" style="width: 5%;">SI No</th>
          <th scope="col" style="width: 45%;">User Details</th>
          <th scope="col" style="width: 50%;">Rating</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;
          $selQry = "SELECT r.rating_count, u.user_name 
                     FROM tbl_rating r 
                     INNER JOIN tbl_user u ON r.user_id = u.user_id 
                     WHERE r.shop_id='" . $_SESSION['sid'] . "'";
          $result = $Con->query($selQry);

          while ($data = $result->fetch_assoc()) {
            $i++;
            $user_rating = (int)$data['rating_count'];
        ?>
        <tr>
          <td class="text-center"><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['user_name']); ?></td>
          <td class="star-rating text-center">
            <?php
              for ($star = 1; $star <= 5; $star++) {
                if ($star <= $user_rating) {
                  echo '<i class="fas fa-star"></i>';
                } else {
                  echo '<i class="far fa-star empty-star"></i>';
                }
              }
            ?>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

</div>


</body>
</html>

<?php
include("Foot.php");
?>