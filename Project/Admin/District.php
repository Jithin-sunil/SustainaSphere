<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
if(isset($_POST['btn_sub']))
{
	$district=$_POST['txt_dist'];
	$insQry="insert into tbl_district(district_name)values('".$district."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("data inserted");
		window.location="District.php";
		</script>
        <?php
	}
}


if(isset($_GET['did']))
{
	$delQry="delete from tbl_district where district_id='".$_GET['did']."'";
	if($Con->query($delQry))
	{
		?>
        <script>
		alert("data Deleted");
		window.location="District.php";
		</script>
        <?php
	}
}

?>
<!-- <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="259" border="1">
    <tr>
      <td width="164">District</td>
      <td width="79"><label for="txt_dist"></label>
      <input type="text" name="txt_dist" id="txt_dist" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_sub" id="btn_sub" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>District Name</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_district";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td><a href="District.php?did=<?php echo $data['district_id']?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
 
</form>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>District Management</title>
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"> -->
<style>
  body {
    background-color: #f0f2f5;
  }
  .card {
    border-radius: 15px;
  }
  .form-control:focus {
    box-shadow: none;
    border-color: #0d6efd;
  }
  .table {
    margin-bottom: 0;
  }
  .table-hover tbody tr:hover {
    background-color: #f8f9fa;
  }
  .btn-primary, .btn-danger {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
  }
  .btn-primary:hover, .btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }
</style>
</head>
<body>
<div>
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm p-4 mb-5">
        <h4 class="card-title text-center mb-4"><i class="fas fa-map-marker-alt me-2"></i>Add New District</h4>
        <form id="form1" name="form1" method="post" action="">
          <div class="mb-3">
            <label for="txt_dist" class="form-label">District Name</label>
            <input type="text" class="form-control" name="txt_dist" id="txt_dist" placeholder="Enter district name" required/>
          </div>
          <div class="d-grid">
            <button type="submit" name="btn_sub" id="btn_sub" class="btn btn-primary">
              <i class="fas fa-check me-2"></i>Submit
            </button>
          </div>
        </form>
      </div>
      <div class="card shadow-sm p-4">
        <h4 class="card-title text-center mb-4"><i class="fas fa-list-alt me-2"></i>List of Districts</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>Sl No</th>
                <th>District Name</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selQry = "select * from tbl_district";
              $row = $Con->query($selQry);
              while ($data = $row->fetch_assoc()) {
                $i++;
              ?>
              <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $data['district_name'] ?></td>
                <td>
                  <a href="District.php?did=<?php echo $data['district_id'] ?>" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash-alt me-1"></i>Delete
                  </a>
                </td>
              </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Footer.php");
?>