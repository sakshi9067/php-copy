<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
$con=mysqli_connect("localhost","root","","demo");
if (!$con) {
	print("not connect");
}
$username=$_REQUEST['username'];
$password=$_REQUEST['password'];
$Email=$_REQUEST['Email'];
$mobileno=$_REQUEST['mobileno'];
$count=mysqli_query($con, "insert into company values('$username','$password','$Email','mobileno')");
if ($count>=1) {
	print("successfully done");
	include("sign.html");
}
mysqli_close($con);
?>
</body>
</html>