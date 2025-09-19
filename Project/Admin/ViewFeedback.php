  <?php
include("../Assets/Connection/Connection.php");
include("Header.php");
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
      <td>Sl No</td>
      <td>Content</td>
      <td>User Details</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_feedback c inner join tbl_user u on c.user_id=u.user_id";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
	  ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['feedback_content'] ?></td>
      <td><?php
   echo "<p>".$data['user_name']."</p>"; 
	   echo "<p>".$data['user_email']."</p>";
	    ?></td>
    </tr>
     <?php 
	}
	?>
  </table>
</form>
</body>
</html> -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Feedback</title>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->

<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> -->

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
}
.table-bordered > :not(caption) > * > * {
    border: 1px solid #dee2e6;
}
</style>
</head>

<body>
<div class="container">
    <div class="card p-4">
        <h3 class="card-title text-center mb-4">
            <i class="fas fa-comment-alt"></i>  Feedback
        </h3>
        <form id="form1" name="form1" method="post" action="">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover align-middle mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th><i class="fas fa-list-ol"></i> Sl No</th>
                            <th><i class="fas fa-file-alt"></i> Content</th>
                            <th><i class="fas fa-user-circle"></i> User Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // You must have a database connection file included here, e.g., include('connection.php');
                        $i = 0;
                        $selQry = "select * from tbl_feedback c inner join tbl_user u on c.user_id=u.user_id";
                        $row = $Con->query($selQry);
                        while ($data = $row->fetch_assoc()) {
                            $i++;
                        ?>
                        <tr>
                            <td><?php echo $i ?></td>
                            <td><?php echo $data['feedback_content'] ?></td>
                            <td>
                                <strong><?php echo $data['user_name']; ?></strong><br>
                                <small class="text-muted"><?php echo $data['user_email']; ?></small>
                            </td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
This video provides a step-by-step tutorial on how to create a Bootstrap table with buttons and icons, which is relevant to styling your feedback table.

<?php
include("Footer.php");
?>