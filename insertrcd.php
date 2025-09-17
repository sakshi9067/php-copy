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
	$count=mysqli_query($con,"insert into student value(103,'bws','gtjb')");
	if($count>=1)
	{
		print("record inserted");
	}
	mysqli_close($con);

?>
</body>
</html>