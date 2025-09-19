<?php
include("../Assets/Connection/Connection.php");

include("Head.php");
if(isset($_POST['btn_submit']))
{

	$content=$_POST['txt_content'];
	$insQry="insert into tbl_feedback(feedback_content,user_id)values('".$content."','".$_SESSION['uid']."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Feedback Added");
		window.location="Feedback.php";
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
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea ="text" name="txt_content" id="txt_content" placeholder="Content" required /></textarea> </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>Content</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_feedback where user_id='".$_SESSION['uid']."'";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['feedback_content']?></td>
      <td>&nbsp;</td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</form>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Feedback</title>

    

    <!-- Font Awesome (optional for icons) -->
    <link 
        rel="stylesheet" 
        href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" 
        crossorigin="anonymous" />

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            margin-top: 50px;
            max-width: 800px;
        }

        .form-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .table-section {
            margin-top: 40px;
        }

        .table thead {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Feedback Form -->
    <div class="form-section">
        <h4 class="mb-4"><i class="fas fa-comment-dots text-primary"></i> Submit Your Feedback</h4>

        <form method="post" action="">
            <div class="form-group">
                <label for="txt_content">Your Feedback</label>
                <textarea 
                    class="form-control" 
                    name="txt_content" 
                    id="txt_content" 
                    rows="4" 
                    placeholder="Enter your feedback here..." 
                    required></textarea>
            </div>

            <div class="text-center">
                <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-success">
                    <i class="fas fa-paper-plane"></i> Submit
                </button>
            </div>
        </form>
    </div>

    <!-- Feedback List -->
    <div class="table-section">
        <h5 class="mb-3"><i class="fas fa-list"></i> My Previous Feedback</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>Sl No</th>
                        <th>Content</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $selQry = "SELECT * FROM tbl_feedback WHERE user_id = '" . $_SESSION['uid'] . "'";
                    $row = $Con->query($selQry);
                    while ($data = $row->fetch_assoc()) {
                        $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo htmlspecialchars($data['feedback_content']); ?></td>
                            <td class="text-center text-muted">—</td> <!-- Placeholder for future actions -->
                        </tr>
                        <?php
                    }
                    ?>
                    <?php if ($i === 0): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No feedback submitted yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Optional Bootstrap JS -->
<script 
    src="https://code.jquery.com/jquery-3.5.1.slim.min.js">
</script>


</body>
</html>
<?php
include("Foot.php");
?>