<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

// Handle Accept/Reject actions
if (isset($_GET['aid'])) {
    $upQry = "UPDATE tbl_shop SET shop_status=1 WHERE shop_id='" . mysqli_real_escape_string($Con, $_GET['aid']) . "'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Shop Accepted'); window.location='ViewShop.php';</script>";
    }
}

if (isset($_GET['rid'])) {
    $upQry = "UPDATE tbl_shop SET shop_status=2 WHERE shop_id='" . mysqli_real_escape_string($Con, $_GET['rid']) . "'";
    if ($Con->query($upQry)) {
        echo "<script>alert('Shop Rejected'); window.location='ViewShop.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Management</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"> -->
    <style>
        body {
            background-color: #f0f2f5;
            padding: 2rem;
        }
        .shop-img {
            max-width: 80px;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #dee2e6;
        }
        .section-title {
            margin: 2rem 0 1rem;
            font-weight: 600;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 1px solid #e9ecef;
        }
        .action-btn {
            margin: 0.2rem;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }
        .status-pending { background: #ffe9a8; color: #856404; }
        .status-accepted { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        a {
            text-decoration: none;
        }
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table th, .table td {
            border-bottom: 1px solid #dee2e6;
            padding: 1rem;
        }
        .table thead th {
            border-bottom-width: 2px;
            background-color: #f8f9fa;
        }
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <h3 class="section-title text-warning"><i class="fas fa-hourglass-half me-2"></i>Pending Shop Requests</h3>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Logo</th>
                            <th>Proof</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $result = $Con->query("SELECT * FROM tbl_shop WHERE shop_status = 0");
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data['shop_name']); ?></td>
                            <td><?php echo htmlspecialchars($data['shop_details']); ?></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" class="shop-img" alt="Shop Logo"></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_proof']); ?>" class="shop-img" alt="Shop Proof"></td>
                            <td><?php echo htmlspecialchars($data['shop_email']); ?></td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td>
                                <a href="ViewShop.php?aid=<?php echo $data['shop_id']; ?>" class="btn btn-success btn-sm action-btn"><i class="fas fa-check"></i> Accept</a>
                                <a href="ViewShop.php?rid=<?php echo $data['shop_id']; ?>" class="btn btn-danger btn-sm action-btn"><i class="fas fa-times"></i> Reject</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No pending shops found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <h3 class="section-title text-success"><i class="fas fa-check-circle me-2"></i>Accepted Shops</h3>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Logo</th>
                            <th>Proof</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $result = $Con->query("SELECT * FROM tbl_shop WHERE shop_status = 1");
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data['shop_name']); ?></td>
                            <td><?php echo htmlspecialchars($data['shop_details']); ?></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" class="shop-img" alt="Shop Logo"></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_proof']); ?>" class="shop-img" alt="Shop Proof"></td>
                            <td><?php echo htmlspecialchars($data['shop_email']); ?></td>
                            <td><span class="status-badge status-accepted">Accepted</span></td>
                            <td>
                                <a href="ViewShop.php?rid=<?php echo $data['shop_id']; ?>" class="btn btn-danger btn-sm action-btn"><i class="fas fa-times"></i> Reject</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No accepted shops found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <h3 class="section-title text-danger"><i class="fas fa-times-circle me-2"></i>Rejected Shops</h3>
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Details</th>
                            <th>Logo</th>
                            <th>Proof</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $result = $Con->query("SELECT * FROM tbl_shop WHERE shop_status = 2");
                        if ($result->num_rows > 0) {
                            while ($data = $result->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data['shop_name']); ?></td>
                            <td><?php echo htmlspecialchars($data['shop_details']); ?></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_logo']); ?>" class="shop-img" alt="Shop Logo"></td>
                            <td><img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['shop_proof']); ?>" class="shop-img" alt="Shop Proof"></td>
                            <td><?php echo htmlspecialchars($data['shop_email']); ?></td>
                            <td><span class="status-badge status-rejected">Rejected</span></td>
                            <td>
                                <a href="ViewShop.php?aid=<?php echo $data['shop_id']; ?>" class="btn btn-success btn-sm action-btn"><i class="fas fa-check"></i> Accept</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>No rejected shops found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js"></script>
</body>
</html>

<?php 
include("Footer.php"); 
?>