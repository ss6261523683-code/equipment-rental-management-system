<?php

include("config/db.php");

$message="";

if(isset($_POST['register']))
{

$name=$_POST['name'];

$email=$_POST['email'];

$password=$_POST['password'];

$query="INSERT INTO users
(name,email,username,password,role,status)
VALUES
('$name','$email','$email','$password','user','active')";

if(mysqli_query($conn,$query))
{
$message="Account created successfully";
}
else
{
$message="Email already exists";
}

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Create Account</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>


<body class="auth-body">


<div class="auth-box">

<h2>Create New Account</h2>


<form method="POST">

<input type="text" name="name" placeholder="Full name" required>

<input type="email" name="email" placeholder="Email address" required>

<input type="password" name="password" placeholder="Create password" required>

<button name="register">Register</button>

</form>


<?php

if($message!="")
{
echo "<p class='success'>$message</p>";
}

?>


<div class="auth-links">

<a href="login.php">Already have account</a>

<a href="index.php">Back to Home</a>

</div>


</div>

</body>

</html>