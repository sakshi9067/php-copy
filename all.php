<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
function fun_select()
{
$con=mysqli_connect("localhost","root","","demo");
if(!$con)
{
	print("not connected");
}

$rs=mysqli_query($con,"select*from student");
while ($row=mysqli_fetch_array($rs))
{
	print($row['name']);
	print($row['rollno']);
	print($row['addr']);

}
mysqli_close($con);
}
 function fun_insert($name,$rollno,$addr)
 {
 	$con=mysqli_connect("localhost","root","","demo");
 	if(!$con)
{
	print("not connected");
}
$count=mysqli_query($con,"insert into student values($rollno,'$name','$addr')");
if($count>=1)
{
	print("record inserted");
}
	mysqli_close($con);
}
function fun_update($name,$rollno,$addr)
{
	$con=mysqli_connect("localhost","root","","demo");

	if(!$con)
	{
	print("not connected");
	}

	$count=mysqli_query($con,"update student set name='$name',addr='$addr' where rollno=$rollno");
if($count>=1)
{
	print("record updated");

}
mysqli_close($con);
}
function fun_delete($rollno)
{
$con=mysqli_connect("localhost","root","","demo");
if(!$con)
{
	print("not connected");
}
$count=mysqli_query($con,"delete from student where rollno=$rollno");
if($count>=1)
{
	print("record deleted");

}
mysqli_close($con);
}
$name=$_REQUEST['name'];
$rollno=$_REQUEST['rollno'];
$addr=$_REQUEST['addr'];

if (isset($_REQUEST['b4'])) {
	fun_select();
}
else if(isset($_REQUEST['b1']))
{
	fun_insert($name,$rollno,$addr);
}
else if (isset($_REQUEST['b2']))
{
	fun_update($name,$rollno,$addr);
}
else if (isset($_REQUEST['b3']))
{
	fun_delete($rollno);
}
?>
</body>
</html>