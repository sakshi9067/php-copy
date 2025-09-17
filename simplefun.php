<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
	
<form name="frm" action="simplefun.php" method="post">
	number 1-<input type="text" name="x"><br>
	number 2-<input type="text" name="y"><br>
	<input type="submit" name="b1" value="add">
</form>
<?php
	
	{
		$x=$_REQUEST['x'];
		$y=$_REQUEST['y'];
		$tot=$x+$y;
		print("tot=".$tot);
	}

?>
</body>
</html>