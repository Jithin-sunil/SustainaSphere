<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['Register']))
{
	$title=$_POST['txt_title'];
	$content=$_POST['txt_content'];
	$insQry="insert into tbl_complaint(complaint_title,complaint_reply,complaint_content,user_id)values('".$title."','".$reply."','".$content."','".$_SESSION['uid']."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("complaint registered");
		window.location="Complaint.php";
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
      <td>Title</td>
      <td><label for="txt_title"></label>
      <input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="Register" id="Register" value="Register" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>Title</td>
      <td>Content</td>
      <td>Reply</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_complaint where user_id='".$_SESSION['uid']."'";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['complaint_title'] ?></td>
      <td><?php echo $data['complaint_content']?></td>
      <td><?php echo $data['complaint_reply'] ?></td>
      <td></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form><br />

</body>
</html>