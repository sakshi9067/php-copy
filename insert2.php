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
		print("not connected");
	}
	$rollno=$_REQUEST['rollno'];
	$name=$_REQUEST['name'];
	$addr=$_REQUEST['addr'];
	$count=mysqli_query($con,"insert into student value($rollno,'$name','$addr')");
	if($count>=1)
	{
		print("record inserted");
	}
	mysqli_close($con);

?>
</body>
</html>