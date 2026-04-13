<?php

session_start();


include("config/db.php");

if(isset($_SESSION['role']))
{
    if($_SESSION['role']=="admin")
    {
        header("Location: admin/dashboard.php");
        exit();
    }

    if($_SESSION['role']=="user")
    {
        header("Location: user/dashboard.php");
        exit();
    }
}

$error="";

if(isset($_POST['login']))
{

$email=$_POST['email'];

$password=$_POST['password'];

$query="SELECT * FROM users 
WHERE email='$email'
AND password='$password'
AND status='active'";

$result=mysqli_query($conn,$query);

$row=mysqli_fetch_assoc($result);

if($row)
{

$_SESSION['username']=$row['name'];

$_SESSION['role']=$row['role'];

if($row['role']=="admin")
{
header("Location: admin/dashboard.php");
}
else
{
header("Location: user/dashboard.php");
}

exit();

}
else
{
$error="Invalid email or password";
}

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Login</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>


<body class="auth-body">


<div class="auth-box">


<h2>Equipment Rental System Login</h2>


<form method="POST">


<input type="email" name="email" placeholder="Enter email" required>


<input type="password" name="password" placeholder="Enter password" required>


<button name="login">Login</button>


</form>


<?php
if($error!="")
{
echo "<p class='error'>$error</p>";
}
?>


<div class="auth-links">

<a href="register.php">Create new account</a>

<a href="index.php">Back to Home</a>

</div>


</div>


<script src="assets/js/script.js"></script>


</body>

</html>