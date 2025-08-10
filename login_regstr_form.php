<html>
<head>
	<title>login form</title>
	   
	<link rel="stylesheet" type="text/css" href="login form style.css">
<link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
</head>
<style>
	body{
	margin: 0;
	padding: 0;
	display: flex;
	justify-content: center;
	align-items: center;
	min-height: 100vh;
	font-family: 'Jost', sans-serif;
	background: linear-gradient(to bottom, #0f0c29, #302b63, #24243e);
}
.main{
	width: 350px;
	height: 500px;
	background: red;
	overflow: hidden;
	background: url("https://img.freepik.com/premium-vector/abstract-realistic-technology-particle-background_23-2148414765.jpg?w=740") no-repeat center/ cover;
	border-radius: 10px;
	box-shadow: 5px 20px 50px #000;
}
#chk{
	display: none;
}
#login{
	font-size: 15px;
}
.signup{
	position: relative;
	width:100%;
	height: 100%;
}
label{
	color: #fff;
	font-size: 2.3em;
	justify-content: center;
	display: flex;
	margin: 60px;
	font-weight: bold;
	cursor: pointer;
	transition: .5s ease-in-out;
}
input{
	width: 60%;
	height: 30px;
	background: #e0dede;
	justify-content: center;
	display: flex;
	margin: 20px auto;
	padding: 10px;
	border: none;
	outline: none;
	border-radius: 10px;
}

.login{
	height: 460px;
	background: #eee;
	border-radius: 60% / 10%;
	transform: translateY(-180px);
	transition: .8s ease-in-out;
}
.login label{
	color: #573b8a;
	transform: scale(.6);
}

#chk:checked ~ .login{
	transform: translateY(-500px);
}
#chk:checked ~ .login label{
	transform: scale(1);	
}
#chk:checked ~ .signup label{
	transform: scale(.6);
}

</style>
<body>
	<div class="main">  	
		<input type="checkbox" id="chk" aria-hidden="true">

			<div class="signup">
				<form ACTION="register.php" METHOD=post>
					<label for="chk" aria-hidden="true">Sign up</label>
					<input type="text" id="name" name="name" placeholder="User name" required="">
					<input type="email" name="email" placeholder="Email" required="">
					<input type="password"id="password1" name="pswd" placeholder="Password" required="">
					<input type="password"id="password2" name="pswd2" placeholder="Password" required="">
					<input type="submit" value="Signup" id="signin"/>
				</form>
			</div>

			<div class="login">
				<form action="login.php" method="post" >
					<label for="chk" aria-hidden="true">Login</label>
					<input type="text" id="name" name="username" placeholder="username" required="" size="25">
					<input type="password" id="password" name="password" placeholder="Password" required="" size="25">
					 <input type="submit" value="Login" id="login" name="submit">

				</form>
			</div>
	</div>
</body>
</html>