<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>

<?php
	
	$con=mysqli_connect("localhost","root","","demo");
	$username=$_REQUEST['username'];
	$password=$_REQUEST['password'];
	
	if(!$con)
	{
		print("not conneced");
	}
	$rs=mysqli_query($con,"select* from company where username='$username'and password='$password'");
	if(mysqli_num_rows($rs)>=1)
	{
		print("login successful");
		include("navpage.html");

	}
	else
	{
		print("failed");
		include("sign.html");
		

	}

	
	mysqli_close($con);
?>
</body>
</html>