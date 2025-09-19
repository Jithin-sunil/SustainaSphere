<?php
include("../Assets/Connection/Connection.php");

include("Head.php");

if(isset($_POST['btn_submit']))
{


$name=$_POST['txt_name'];
$photo=$_FILES['txt_photo']['name'];
$path=$_FILES['txt_photo']['tmp_name'];
move_uploaded_file($path,"../Assets/Files/Shop/".$photo);
$details=$_POST['txt_details'];
$shop_id=$_SESSION['sid'];

$inQry="insert into tbl_items(item_name,item_photo,item_details,shop_id)values('".$name."','".$photo."','".$details."','".$shop_id."')";

if ($Con->query($inQry))
{ 
   ?>
   <script>
   alert("Added");
   window.location="Additems.php";
  </script>
  <?php 
}
}
if(isset($_GET['aid']))
{
	$delQry="delete from tbl_items where item_id='".$_GET['aid']."'";
	if($Con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Additems.php";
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
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" placeholder="Enter Name" required /></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="txt_photo"></label>
      <input type="file" name="txt_photo" id="txt_photo" /></td>
    </tr>
    <tr>
      <td>Details</td>
      <td><label for="txt_details"></label>
      <textarea ="text" name="txt_details" id="txt_details" placeholder="Enter Details" required /></textarea> </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
<table width="200" border="1">
  <tr>
    <td>SI NO</td>
    <td>NAME</td>
    <td>PHOTO</td>
    <td>DETAILS</td>
    <td>ACTION</td>
  </tr>
  
   <?php
	$i=0;
	$selQry="select * from tbl_items where shop_id='".$_SESSION['sid']."'";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['item_name'] ?></td>
    <td><img src="../Assets/Files/Shop/<?php echo $data['item_photo'] ?>" width="100" height="100"/></td>
    <td><?php echo $data['item_details'] ?></td>
    <td><a href="Additems.php?aid=<?php echo $data['item_id']?>">delete</a></td>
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
  <title>Manage Items</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

 
</head>
<body>

<div class="container my-5">

  <!-- Form Card -->
  <div class="card mb-5 shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Add New Item</h4>
    </div>
    <div class="card-body">
      <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

        <div class="mb-3">
          <label for="txt_name" class="form-label">Name</label>
          <input type="text" class="form-control" name="txt_name" id="txt_name" placeholder="Enter Name" required />
        </div>

        <div class="mb-3">
          <label for="txt_photo" class="form-label">Photo</label>
          <input type="file" class="form-control" name="txt_photo" id="txt_photo" />
        </div>

        <div class="mb-3">
          <label for="txt_details" class="form-label">Details</label>
          <textarea class="form-control" name="txt_details" id="txt_details" rows="4" placeholder="Enter Details" required></textarea>
        </div>

        <div class="text-center">
          <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success">
            Submit
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Items Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-dark">
        <tr>
          <th scope="col">SI NO</th>
          <th scope="col">NAME</th>
          <th scope="col">PHOTO</th>
          <th scope="col">DETAILS</th>
          <th scope="col">ACTION</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $i = 0;
          $selQry = "SELECT * FROM tbl_items WHERE shop_id='" . $_SESSION['sid'] . "'";
          $row = $Con->query($selQry);
          while ($data = $row->fetch_assoc()) {
            $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo htmlspecialchars($data['item_name']); ?></td>
          <td>
            <img src="../Assets/Files/Shop/<?php echo htmlspecialchars($data['item_photo']); ?>" 
                 alt="<?php echo htmlspecialchars($data['item_name']); ?>" 
                 width="100" height="100" class="img-thumbnail" />
          </td>
          <td><?php echo nl2br(htmlspecialchars($data['item_details'])); ?></td>
          <td>
            <a href="Additems.php?aid=<?php echo $data['item_id']; ?>" 
               class="btn btn-danger btn-sm" 
               onclick="return confirm('Are you sure you want to delete this item?');">
               Delete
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


</body>
</html>

<?php
include("Foot.php");
?>