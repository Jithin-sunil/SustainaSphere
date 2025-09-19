<?php
include("../Assets/Connection/Connection.php");

include("Head.php");
$select = "SELECT SUM(point_value) AS total_points FROM tbl_point WHERE user_id = '".$_SESSION['uid']."' and point_status=1";

$row=$Con->query($select);
$data=$row->fetch_assoc();
?>
<!--  -->
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Points</title>

    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" crossorigin="anonymous" />

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table thead {
            background-color: #007bff;
            color: white;
        }
        .redeem-btn {
            background-color: #28a745;
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
        }
        .redeem-btn:hover {
            background-color: #218838;
            color: white;
        }
        .rating-stars i {
            font-size: 18px;
        }
        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center mb-4"><i class="fas fa-coins text-warning"></i> My Points</h2>

    <!-- Total Points Section -->
    <div class="card mb-5">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5>Total Points:</h5>
                    <p class="h4 text-primary">
                        <?php echo $data['total_points']; ?>
                    </p>
                </div>
                <div class="col-md-6 text-md-right">
                    <?php if ($data['total_points'] >= 50): ?>
                        <a href="Redeem.php" class="redeem-btn">
                            <i class="fas fa-gift"></i> Redeem Now
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Shop Points Table -->
    <h4 class="mb-3">Shop-wise Point Details</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>Sl. No</th>
                    <th>Shop Details</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $i = 0;
                $selQry = "SELECT s.shop_id, s.shop_name, SUM(p.point_value) as total_points 
                            FROM tbl_point p 
                            INNER JOIN tbl_shop s ON p.shop_id = s.shop_id 
                            WHERE p.user_id = '" . $_SESSION['uid'] . "' AND point_status = 1
                            GROUP BY s.shop_id, s.shop_name";

                $row = $Con->query($selQry);
                while ($data = $row->fetch_assoc()) {
                    $i++;

                    // Rating Section
                    $average_rating = 0;
                    $total_review = 0;
                    $query = "SELECT AVG(rating_count) as avg_rate, COUNT(rating_id) as count_rate 
                              FROM tbl_rating 
                              WHERE shop_id = '" . $data["shop_id"] . "'";
                    $result = $Con->query($query)->fetch_assoc();
                    if ($result['count_rate'] > 0) {
                        $average_rating = $result['avg_rate'];
                        $total_review = $result['count_rate'];
                    }

                    echo '<tr>';
                    echo '<td>' . $i . '</td>';
                    echo '<td>';
                    echo '<strong>' . htmlspecialchars($data['shop_name']) . '</strong><br>';

                    // Render stars
                    echo '<div class="rating-stars text-center mt-2">';
                    $full_stars = floor($average_rating);
                    $decimal_part = $average_rating - $full_stars;
                    for ($s = 1; $s <= 5; $s++) {
                        if ($s <= $full_stars) {
                            echo '<i class="fas fa-star text-warning"></i>';
                        } elseif ($s == ($full_stars + 1) && $decimal_part >= 0.25) {
                            echo '<i class="fas fa-star-half-alt text-warning"></i>';
                        } else {
                            echo '<i class="far fa-star text-secondary"></i>';
                        }
                    }
                    echo '</div>';

                    echo '<div class="text-center text-muted small">';
                    echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)';
                    echo '</div>';
                    echo '</td>';

                    echo '<td>' . $data['total_points'] . '</td>';
                    echo '</tr>';
                }
            ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
include("Foot.php");
?>