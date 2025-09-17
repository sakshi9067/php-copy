<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
<?php
    $con=mysqli_connect("localhost","root","","mydb");
    $unm= $_REQUEST['unm'];
    $pwd= $_REQUEST['pwd'];
    if(!con)
    {

        print("not connected");
    }
    
    $rs=mysqli_query($con,"select from student where username ='$unm' and password= 'pwd'");
    if(mysqli_num_rows($rs)>=1)
    {
        include("welcome.html");
    }
    else
    {
        print("login success")
        include("loginform.html")
    }
    mysqli_close($con);

?>
</body>
</html>