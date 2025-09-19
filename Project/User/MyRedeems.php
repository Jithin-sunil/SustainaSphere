<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

$user_id = $_SESSION['uid'];


$query = "SELECT *
          FROM tbl_redeem r
         
          WHERE r.user_id = '$user_id'
          ORDER BY r.redeem_date DESC";

$res = $Con->query($query);
?>

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Redeems</title>

    
    <!-- Font Awesome -->
    <link 
        rel="stylesheet" 
        href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        crossorigin="anonymous" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        h2 {
            margin-bottom: 30px;
            text-align: center;
            color: #343a40;
        }

        table {
            background-color: #ffffff;
        }

        .table th {
            background-color: #007bff;
            color: white;
        }

        .fa-ticket-alt {
            margin-right: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-ticket-alt"></i> My Redeemed Discounts</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Sl. No</th>
                    <th scope="col">Redeem Code</th>
                    <th scope="col">Redeem Date</th>
                    <th scope="col">Expiry Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                while ($data = $res->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo htmlspecialchars($data['redeem_code']) ?></td>
                        <td><?php echo htmlspecialchars($data['redeem_date']) ?></td>
                        <td><?php echo htmlspecialchars($data['redeem_expirydate']) ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Optional JavaScript for Bootstrap -->
<script 
    src="https://code.jquery.com/jquery-3.5.1.slim.min.js">
</script>


</body>
</html>
<?php
include("Foot.php");
?>