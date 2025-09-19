<?php
include("../Assets/Connection/Connection.php");
session_start();

$user_id = $_SESSION['uid'];


$totalPoints = 0;
$query = "SELECT SUM(point_value) AS total_points 
          FROM tbl_point 
          WHERE user_id = '$user_id' AND point_status = 1";
$result = $Con->query($query);
if ($data = $result->fetch_assoc()) {
    $totalPoints = (int)$data['total_points'];
}

if (isset($_POST['btn_submit'])) {
    $discount = $_POST['sel_discount'];

    
    if ($discount == 10) {
        $requiredPoints = 20;
    } elseif ($discount == 20) {
        $requiredPoints = 50;
    } elseif ($discount == 30) {
        $requiredPoints = 100;
    } else {
        $requiredPoints = 0;
    }

    
    if ($discount > 0 && $totalPoints >= $requiredPoints) {
        echo $redeem = "RD" . rand(1000, 9999) . time();

        $insQry = "INSERT INTO tbl_redeem (redeem_date, redeem_code, redeem_expirydate, user_id) 
                   VALUES (CURDATE(), '$redeem', DATE_ADD(CURDATE(), INTERVAL 60 DAY), '$user_id')";
        
        if ($Con->query($insQry)) {
          
            $getPointsQry = "SELECT point_id, point_value FROM tbl_point 
                             WHERE  user_id = '$user_id' AND point_status = 1 
                             ORDER BY point_id ASC";
            $pointResult = $Con->query($getPointsQry);

            $selectedPointIds = [];
            $collectedPoints = 0;

            while ($row = $pointResult->fetch_assoc()) {
                $collectedPoints += $row['point_value'];
                $selectedPointIds[] = $row['point_id'];
                
                if ($collectedPoints >= $requiredPoints) {
                    break;
                }
            }

            if ($collectedPoints >= $requiredPoints) {
                foreach ($selectedPointIds as $pid) {
                    $Con->query("UPDATE tbl_point SET point_status = 0 WHERE point_id = '$pid'");
                }
                echo "<script>alert('Redeem Generated'); window.location='Points.php';</script>";
            } else {
                echo "<script>alert('Error: Not enough usable point value.');</script>";
            }
        } else {
            echo "<script>alert('Failed to insert redeem record.');</script>";
        }
    } else {
        echo "<script>alert('Not enough points for selected discount.');</script>";
    }
}
?>

<!-- HTML FORM -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Discount Form</title>
</head>
<body>
<form method="post">
  <input type="hidden" name="sid" value="<?php echo $shop_id ?>" />
  <table width="300" border="1" align="center">
    <tr>
      <td>DISCOUNT</td>
      <td>
        <select name="sel_discount">
          <?php
          if ($totalPoints >= 100) {
              echo "<option value='30'>30% Discount</option>";
          }
          if ($totalPoints >= 50) {
              echo "<option value='20'>20% Discount</option>";
          }
          if ($totalPoints >= 20) {
              echo "<option value='10'>10% Discount</option>";
          }
          if ($totalPoints < 20) {
              echo "<option value='0'>No Discount Available</option>";
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input name="btn_submit" type="submit" value="Apply Discount" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
