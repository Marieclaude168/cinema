<?php

 session_start();
if($_POST["name"] && $_POST["email"] && $_POST["pswd"] && $_POST["pswd2"] )
{
	if($_POST["pswd"]==$_POST["pswd2"])
	{
    require 'connection.php';

    $sql="insert into account (username,email,password,role)values('$_POST[name]','$_POST[email]','$_POST[pswd]',2)";
    $result=mysqli_query($con,$sql) or die(mysql_error());		
    print "<h1>you have registered sucessfully</h1>";
   
    print "<a href='login_regstr_form.php'>go to login page</a>";
	}
	else print "passwords doesnt match";
}
else print"invaild input data";

?>