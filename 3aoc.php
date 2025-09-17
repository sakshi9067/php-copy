<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
	function fun()
	{
		$area=$p*$r*$r;
		return = $r;
	}
	$p=$_REQUEST['p'];
	$r=$_REQUEST['r'];
	$r=fun($p,$r);
	print("area=".$r);
?>
</body>
</html>