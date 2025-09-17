<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
	function fun_aoc($l,$b)
	{
		$aoc=$l*$b*$b; 
		print("aoc=".$aoc);
	}
	function fun_aor($l,$b)
	{
		$aor=$l*$b;
		print("aor=".$aor);
	}
	
	$l=$_REQUEST['l'];
	$b=$_REQUEST['b'];
	if(isset($_REQUEST['b1']))
	{
		fun_aoc($l,$b);
	}
	else if(isset($_REQUEST['b2']))
	{
		fun_aor($l,$b);
	}
?>
</body>
</html>