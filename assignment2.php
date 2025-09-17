<!DOCTYPE html>
<html>
<head>
	<title></title>
</head>
<body>
<?php
function fun_fact($n)
{
	$fact=1;
	for ($i=1; $i <=$n ; $i++)
	{ 
		$fact=$fact*$i;
	}
	echo("fact=".$fact);
}
function fun_table($n)
{
	for ($i=1; $i <=10 ; $i++)
	{ 
		$table=$n*$i;
		print($n*$i);
	}
			
}

$n=$_REQUEST['n'];


		if (isset($_REQUEST['b1'])) 
		{
            fun_fact($n);
        }
        elseif (isset($_REQUEST['b2'])) 
        {
        	fun_table($n);
        }
       
        

?>
</body>
</html>