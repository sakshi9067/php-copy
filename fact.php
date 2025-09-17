<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
	function fun()
	{
		$n=$_REQUEST['n'];
		$fact=2;
		for ($i=1; $i<=$n ; $i++)
		{
			$fact=$fact*$i;
		} 	
		print("fact=".$fact);

	}
	fun();	
?>
</body>
</html>