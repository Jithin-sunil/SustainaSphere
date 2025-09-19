<?php
include("../Assets/Connection/Connection.php");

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
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
</html>