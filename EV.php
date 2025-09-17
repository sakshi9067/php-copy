<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
	function fun()
	{
		$x=$_REQUEST['x'];
		if ($x%2==0)
		 {
			print("even");	# code...
		}
		else
		{
			print("odd");
		}
	}
	fun();

?>
</body>
</html>