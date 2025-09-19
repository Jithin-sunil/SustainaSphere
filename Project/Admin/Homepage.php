<?php
include('Header.php');
include('../Assets/Connection/Connection.php');

// Fetch counts
$userCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_user")->fetch_assoc()['c'];
$shopCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_shop")->fetch_assoc()['c'];
$itemCount   = $Con->query("SELECT COUNT(*) as c FROM tbl_items")->fetch_assoc()['c'];

?>

<div class="row">
  <!-- Total Users -->
  <div class="col-sm-6 col-xl-4">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-primary text-white rounded-circle p-3 me-3">
          <i class="ti ti-users fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Users</h6>
          <h4 class="fw-bold mb-0"><?php echo $userCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Shops -->
  <div class="col-sm-6 col-xl-4">
    <div class="card border-0 shadow-sm p=3">
      <div class="d-flex align-items-center">
        <div class="bg-success text-white rounded-circle p-3 me-3">
          <i class="ti ti-store fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Shops</h6>
          <h4 class="fw-bold mb-0"><?php echo $shopCount; ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Items -->
  <div class="col-sm-6 col-xl-4">
    <div class="card border-0 shadow-sm p-3">
      <div class="d-flex align-items-center">
        <div class="bg-warning text-white rounded-circle p-3 me-3">
          <i class="ti ti-package fs-4"></i>
        </div>
        <div>
          <h6 class="fw-semibold mb-1">Total Items</h6>
          <h4 class="fw-bold mb-0"><?php echo $itemCount; ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Items -->
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Recent Items</h5>
        <div class="row">
          <?php
          $items = $Con->query("SELECT * FROM tbl_items ORDER BY item_id DESC LIMIT 4");
          while($row = $items->fetch_assoc()) {
          ?>
          <div class="col-sm-6 col-xl-3">
            <div class="card overflow-hidden rounded-2">
              <div class="position-relative">
                <img src="../Assets/Files/Shop/<?php echo $row['item_photo']; ?>" 
                     class="card-img-top rounded-0" 
                     alt="<?php echo $row['item_name']; ?>">
              </div>
              <div class="card-body pt-3 p-4">
                <h6 class="fw-semibold fs-4"><?php echo $row['item_name']; ?></h6>
                <p class="mb-1"><?php echo $row['item_details']; ?></p>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Latest Complaints -->
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card w-100">
      <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Latest Complaints</h5>
        <div class="table-responsive">
          <table class="table text-nowrap mb-0 align-middle">
            <thead class="text-dark fs-4">
              <tr>
                <th>ID</th>
                <th>User</th>
                <th>Title</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $complaints = $Con->query("SELECT c.*, u.user_name 
                                         FROM tbl_complaint c 
                                         LEFT JOIN tbl_user u ON c.user_id=u.user_id 
                                         ORDER BY complaint_id DESC LIMIT 5");
              while($c = $complaints->fetch_assoc()) {
              ?>
              <tr>
                <td><?php echo $c['complaint_id']; ?></td>
                <td><?php echo !empty($c['user_name']) ? $c['user_name'] : 'N/A'; ?></td>
                <td><?php echo $c['complaint_title']; ?></td>
                <td>
                  <span class="badge bg-<?php echo empty($c['complaint_reply']) ? 'warning' : 'success'; ?>">
                    <?php echo empty($c['complaint_reply']) ? 'Pending' : 'Replied'; ?>
                  </span>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include('Footer.php');
?>
