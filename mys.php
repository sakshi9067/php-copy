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
	$rs=mysqli_query($con,"select*from college");
	while ($row=mysqli_fetch_array($rs))
	{
		print($row['rollno']." ");
		print($row['name']." ");
		print($row['address']." ");
		print("<br>");	
	}
	mysqli_close($con);
?>
</body>
</html>