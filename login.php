<?php
session_start(); // Starting Session
$error=''; // Variable To Store Error Message
if (isset($_POST['submit'])) {
	if (empty($_POST['username']) || empty($_POST['password'])) {
		$error = "Username or Password is invalid";
	}else{
		$username=$_POST['username'];
		$password=$_POST['password'];		
		// To protect MySQL injection for Security purpose
		$username = stripslashes($username);
		$password = stripslashes($password);
		//require 'connection.php';
		require 'connection.php';
		$sql="select * from account where username='".$username."' 
		AND password='".$password."'";
		$result=mysqli_query($con,$sql);
		$rows=mysqli_num_rows($result);//count the rows
		if ($rows == 1) { //username is matching with the password
			$_SESSION['login_user']=$username; // Set the Session
			$res = mysqli_fetch_array($result);
			
			if ($res['role'] ==1){		
				$_SESSION['role']= "admin";//assign a role
				header("location: index1.php"); // Redirecting To Other Page
			}else if ($res['role'] ==2){
				$_SESSION['role']= "user";//assign a role
				header("location: index.php"); // Redirecting To Other Page
			
			}else
				print_r($res);
				//header("location: error.php");
		} else {
			$error = "Username or Password is invalid";
		}
		mysqli_close($con); // Closing Connection
	}
}
?>