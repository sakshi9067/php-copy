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
	$username=$_REQUEST['username'];
	$count=mysqli_query($con,"delete from company where username=$username");
	if($count>=1)
	{
		print("record deleted");
	}
	mysqli_close($con);
?>
</body>
</html>