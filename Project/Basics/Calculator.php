<?php
$result="";
if (isset($_POST['btn_add']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$result=$num1+$num2;
}
else if(isset($_POST['btn_sub']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$result=$num1-$num2;
	
}
else if(isset($_POST['btn_div']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$result=$num1/$num2;
}
else if(isset($_POST['btn_mul']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	$result=$num1*$num2;
}
?>




<form id="form1" name="form1" method="post" action="">
  <table width="315" border="1">
    <tr>
      <td width="68">Number 1</td>
      <td width="231"><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>Number 2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_add" id="btn_add" value="+" />
        <input type="submit" name="btn_sub" id="btn_sub" value="-" />
        <input type="submit" name="btn_div" id="btn_div" value="/" />
        <input type="submit" name="btn_mul" id="btn_mul" value="*" />
      </div></td>
    </tr>
    <tr>
      <td><p>Result</p></td>
      <td><?php echo $result?></td>
    </tr>
  </table>
</form>

