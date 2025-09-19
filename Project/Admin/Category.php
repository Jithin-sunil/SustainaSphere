<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
 if(isset($_POST['btn_submit']))
 {
	      $categoryname=$_POST['txt_category'];
	      $insQry="insert into tbl_category(category_name)value('".$categoryname."')";
		  if($Con->query($insQry))
 {
	      ?>
          <script>
		  alert("Category Saved");
		  window.location="category.php";
		  </script>
<?php
 }
 }
 if(isset($_GET['cat']))
 {
	 $delQry="delete from tbl_category where category_id='".$_GET['cat']."'";
	 if($Con->query($delQry))
	 {
		 ?>
		 <script>
		 alert("data deleted");
		 window.location="category.php";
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
  <table width="345" border="1">
    <tr>
      <td width="175">Category Name</td>
      <td width="154"><label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SLNO</td>
      <td>NAME</td>
      <td>ACTION</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_category";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['category_name'] ?></td>
      <td><a href="category.php?cat=<?php echo $data['category_id']?>">delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
 
</form>
</body>
</html> -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Category Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    body {
        background-color: #f8f9fa;
    }
    .container {
        margin-top: 50px;
    }
    .card {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
    }
    .table {
        border-radius: 10px;
        overflow: hidden;
        border-collapse: collapse;
    }
    .table th, .table td {
        border: 1px solid #dee2e6;
    }
</style>
</head>

<body>
<div class="container">
    <div class="card p-4">
        <h3 class="card-title text-center mb-4">Category Management</h3>
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group row justify-content-center">
                <label for="txt_category" class="col-sm-4 col-form-label text-right">
                    <i class="fas fa-tag"></i> Category Name
                </label>
                <div class="col-sm-6">
                    <input type="text" name="txt_category" id="txt_category" class="form-control" />
                </div>
            </div>
            <div class="form-group row justify-content-center">
                <div class="col-sm-10 text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Submit
                    </button>
                </div>
            </div>
        </form>
    </div>

    <h4 class="mt-5 mb-3 text-center">Existing Categories</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>SLNO</th>
                    <th>NAME</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i=0;
                $selQry="select * from tbl_category";
                $row=$Con->query($selQry);
                while($data=$row->fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $data['category_name'] ?></td>
                    <td><a href="category.php?cat=<?php echo $data['category_id']?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt"></i> Delete
                    </a></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
include("Footer.php");
?>