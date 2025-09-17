<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
	$con=mysqli_connect("localhost","root","","demo");
	if(!$con)
	{
		print("not connectd");
	}
	$rollno=$_REQUEST['rollno'];
	$name=$_REQUEST['name'];
	$addr=$_REQUEST['addr'];
	$count=mysqli_query($con,"update student set name='$name',addr='$addr'where rollno=$rollno");
	if($count>=1)
	{
		print("record updated");
	}
	mysqli_close($con);
?>
</body>
</html>