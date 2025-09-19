<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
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
    <title>Professional Form</title>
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
        <h3 class="card-title text-center mb-4">Place Management</h3>
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group row">
                <label for="sel_District" class="col-sm-2 col-form-label">
                    <i class="fas fa-map-marker-alt"></i> District
                </label>
                <div class="col-sm-10">
                    <input type="hidden" name="txt_hidden" value="<?php echo $pid ?>"/>
                    <select name="sel_district" id="sel_district" class="form-control">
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
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <label for="name_txt" class="col-sm-2 col-form-label">
                    <i class="fas fa-city"></i> Place
                </label>
                <div class="col-sm-10">
                    <input type="text" name="name_txt" id="name_txt" class="form-control" placeholder="Enter place name" />
                </div>
            </div>

            <div class="form-group row">
                <div class="col-sm-12 text-center">
                    <button type="submit" name="submit_btn" id="submit_btn" class="btn btn-primary mr-2">
                        <i class="fas fa-save"></i> Submit
                    </button>
                    <button type="submit" name="clear_btn" id="clear_btn" class="btn btn-secondary">
                        <i class="fas fa-eraser"></i> Clear
                    </button>
                </div>
            </div>
        </form>
    </div>

    <h4 class="mt-5 mb-3 text-center">Existing Places</h4>
    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead class="thead-dark">
                <tr>
                    <th>Sl No</th>
                    <th>District</th>
                    <th>Place</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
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
                        <td>
                            <a href="Place.php?did=<?php echo $data['place_id']?>" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> Delete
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
include("Footer.php");