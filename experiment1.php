<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	<table>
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
	{ ?>
		<tr>
		<td> <?php print($row['name']);?> </td>
		<td> <?php print($row['rollno']);?> </td>
		<td> <?php print($row['addr']);?> </td>
		</tr>
	<?php
	}
	mysqli_close($con);
	}
	?>
</table>
</body>
</html>