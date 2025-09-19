<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
$selQry="select * from tbl_complaint where complaint_id='".$_GET['did']."'";
	$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
	
if(isset($_POST['btn_submit']))	
{
 $reply=$_POST['txt_reply'];
 $upQry="update tbl_complaint set complaint_reply='".$reply."',complaint_status=1 where complaint_id='".$_GET['did']."'";
	if($Con->query($upQry))
	{
		?>
        <script>
		alert("replied");
		window.location="ViewComplaints.php";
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
  <table width="200" border="1">
    <tr>
      <td>Title</td>
      <td>&nbsp;<?php echo $data['complaint_title'] ?></td>
    </tr>
    <tr>
      <td>Content</td>
      <td>&nbsp;<?php echo $data['complaint_content']?></td>
    </tr>
    <tr>
      <td>Reply</td>
      <td><label for="txt_reply"></label>
      <input type="text" name="txt_reply" id="txt_reply" value="<?php echo $data['complaint_reply']?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html> -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply to Complaint</title>

<style>
  body {
    padding: 30px;
    background-color: #f8f9fa;
  }
  .form-table {
    background-color: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 600px;
    margin: auto;
  }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table class="table table-bordered form-table">
    <tr class="table-primary text-center">
      <th colspan="2"><h4>Reply to Complaint</h4></th>
    </tr>
    <tr>
      <td class="fw-bold">Title</td>
      <td><?php echo $data['complaint_title'] ?></td>
    </tr>
    <tr>
      <td class="fw-bold">Content</td>
      <td><?php echo $data['complaint_content']?></td>
    </tr>
    <tr>
      <td class="fw-bold">Reply</td>
      <td>
        <input type="text" name="txt_reply" id="txt_reply" 
               class="form-control" 
               value="<?php echo $data['complaint_reply']?>" />
      </td>
    </tr>
    <tr>
      <td colspan="2" class="text-center">
        <input type="submit" name="btn_submit" id="btn_submit" 
               value="Submit" class="btn btn-success" />
      </td>
    </tr>
  </table>
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include("Footer.php");
?>