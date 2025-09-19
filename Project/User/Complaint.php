<?php
include("../Assets/Connection/Connection.php");

include("Head.php");

// Handle Deletion
if (isset($_GET['delid'])) {
    $delId = $_GET['delid'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '$delId' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Complaint deleted successfully'); window.location='Complaint.php';</script>";
    } else {
        echo "<script>alert('Failed to delete complaint');</script>";
    }
}

// Handle Insertion
if (isset($_POST['Register'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id) 
               VALUES('$title', '$content', '" . $_SESSION['uid'] . "')";

    if ($Con->query($insQry)) {
        echo "<script>alert('Complaint registered'); window.location='Complaint.php';</script>";
    } else {
        echo "<script>alert('Error registering complaint');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Complaint Submission</title>
  <!-- Bootstrap 5 CSS -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
  <style>
    body {
      background-color: #f8f9fa;

    }
    .container {
      max-width: 800px;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Complaint Form -->
  <div class="form-section">
    <h2 class="text-center mb-4">Submit a Complaint</h2>
    <form method="post">
      <div class="mb-3">
        <label for="txt_title" class="form-label">Title</label>
        <input type="text" name="txt_title" id="txt_title" class="form-control" placeholder="Enter Complaint Title" required>
      </div>
      <div class="mb-3">
        <label for="txt_content" class="form-label">Content</label>
        <textarea name="txt_content" id="txt_content" class="form-control" rows="5" placeholder="Enter Complaint Details" required></textarea>
      </div>
      <div class="text-center">
        <button type="submit" name="Register" id="Register" class="btn btn-primary">Submit Complaint</button>
      </div>
    </form>
  </div>

  <!-- Complaints Table -->
  <div class="table-section">
    <h3 class="text-center mb-4">Your Complaints</h3>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>Sl No</th>
          <th>Title</th>
          <th>Content</th>
          <th>Reply</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 0;
        $selQry = "SELECT * FROM tbl_complaint WHERE user_id='" . $_SESSION['uid'] . "'";
        $result = $Con->query($selQry);
        if ($result->num_rows > 0) {
          while ($data = $result->fetch_assoc()) {
            $i++;
            ?>
            <tr>
              <td><?php echo $i ?></td>
              <td><?php echo htmlspecialchars($data['complaint_title']) ?></td>
              <td><?php echo nl2br(htmlspecialchars($data['complaint_content'])) ?></td>
              <td>
                <?php
                if (!empty($data['complaint_reply'])) {
                  echo htmlspecialchars($data['complaint_reply']);
                } else {
                  echo '<span class="text-muted">Pending</span>';
                }
                ?>
              </td>
              <td>
                <a href="Complaint.php?delid=<?php echo $data['complaint_id']; ?>" 
                   onclick="return confirm('Are you sure you want to delete this complaint?')"
                   class="btn btn-sm btn-outline-danger">Delete</a>
              </td>
            </tr>
            <?php
          }
        } else {
          echo '<tr><td colspan="5" class="text-center text-muted">No complaints submitted yet.</td></tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Bundle JS -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->

</body>
</html>

<?php include("Foot.php"); ?>
