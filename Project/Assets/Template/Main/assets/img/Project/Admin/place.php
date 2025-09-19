<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['submit_btn']))
{
	$place=$_POST['name_txt'];
	$dis=$_POST["sel_district"];
	
	$insQry="insert into tbl_place(place_name,district_id)values('".$place."','".$dis."')";
	if($Con->query($insQry))
{
	?>
    <script>
	alert("data inserted");
	window.location="place.php";
	</script>
	<?php
}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_place where place_id='".$_GET['eid']."'";
	if($Con->query($delQry))
	{
		?>
        <script>
		alert("Deleted");
		window.location="place.php";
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
  <table width="200" border="1">
    <tr>
      <td>District</td>
      <td><label for="sel_District"></label>
          <input type="hidden" name="txt_hidden" value="<?php echo $pid ?>"/>
          <select name="sel_District" id="sel_District">
          <option>Select district</option>
         <?php

	$selQry="select * from tbl_district";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
	
	?>
     <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name'] ?></option>
     
    <?php
	}
	?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="enter place name_txt"></label>
      <input type="text" name="name_txt" id="name_txt" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="submit_btn" id="submit_btn" value="Submit" />        
        <input name="clear_btn" type="submit" id="clear_btn" value="clear" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$sel="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
	$res=$Con->query($sel);
	while($data=$res->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
      <td><a href="Place.php?did=<?php echo $data['place_id']?>">Delete</a></td>
    </tr>
    <?php 
	}
	?>
  </table>
</form>
</body>
</html>