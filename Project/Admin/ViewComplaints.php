<?php
include("../Assets/Connection/Connection.php");
include('Header.php');
?>

<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<style>
  .table-bordered > :not(caption) > * > * {
  border-width: 0 var(--bs-border-width);
  border-color: black;
}
  
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <div class="container-fluid mt-4">
    <div class="card shadow-lg border-0">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">User Complaints</h5>
      </div>
      <div class="card-body" >
        <div class="table-responsive" style="background-color: #00000016;">
          <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark">
              <tr>
                <th>Sl No</th>
                <th>Title</th>
                <th>Content</th>
                <th>User Details</th>
                <th>Reply</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selQry = "SELECT * FROM tbl_complaint c 
                         INNER JOIN tbl_user u ON c.user_id = u.user_id";
              $row = $Con->query($selQry);
              while ($data = $row->fetch_assoc()) {
                  $i++;
              ?>
                <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $data['complaint_title']; ?></td>
                  <td><?php echo $data['complaint_content']; ?></td>
                  <td>
                    <?php
                      echo "<strong>" . $data['user_name'] . "</strong><br>";
                      echo "<small>" . $data['user_email'] . "</small>";
                    ?>
                  </td>
                  <td>
                    <?php
                      echo !empty($data['complaint_reply']) 
                          ? $data['complaint_reply'] 
                          : "<span class='text-warning'>No reply yet</span>";
                    ?>
                  </td>
                  <td>
                    <a href="Reply.php?did=<?php echo $data['complaint_id']; ?>" class="btn btn-sm btn-outline-primary">Reply</a>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</form>

</body>
</html> -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Complaints</title>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->

<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWixL+rE/L/bY6T8A86Cq72aP66Dq94f56tL/9+R/K5s46/eT3I5qf0D00p16s38c3wA==" crossorigin="anonymous" referrerpolicy="no-selection" /> -->

<style>
/* Custom CSS for borders and background */
body {
    background-color: #f0f2f5;
}
.table-bordered > :not(caption) > * > * {
    border-color: #dee2e6;
}
.card-header {
    border-bottom: 3px solid rgba(255, 255, 255, 0.1);
}
.table-dark th {
    background-color: #343a40 !important;
}
.table-hover tbody tr:hover {
    background-color: #f5f5f5;
}
.btn-outline-primary {
    border-color: #0d6efd;
    color: #0d6efd;
}
.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}
.table-responsive {
    background-color: #ffffff;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <div class="container-fluid mt-4">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <h5 class="mb-0">User Complaints</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Sl No</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>User Details</th>
                                <th>Reply</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 0;
                            // **You must have a database connection file included here, e.g., include('connection.php');**
                            $selQry = "SELECT * FROM tbl_complaint c INNER JOIN tbl_user u ON c.user_id = u.user_id";
                            $row = $Con->query($selQry);
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                            ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo $data['complaint_title']; ?></td>
                                    <td><?php echo $data['complaint_content']; ?></td>
                                    <td>
                                        <?php
                                        echo "<strong>" . $data['user_name'] . "</strong><br>";
                                        echo "<small>" . $data['user_email'] . "</small>";
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if (!empty($data['complaint_reply'])) {
                                            echo "<span class='text-success'>" . $data['complaint_reply'] . "</span>";
                                        } else {
                                            echo "<span class='text-warning'><i class='fas fa-clock'></i> Pending</span>";
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <a href="Reply.php?did=<?php echo $data['complaint_id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-reply"></i> Reply
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
<?php
include('Footer.php');
?>