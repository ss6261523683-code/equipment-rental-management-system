<?php
session_start();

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
?>

<!DOCTYPE html>

<html>

<head>

<title>Equipment Rental System</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>


<body>


<?php include("includes/header.php"); ?>


<section class="hero">

<div class="hero-content">

<h1>
Equipment Rental Management System
</h1>

<p>
Manage equipment easily. Rent items quickly. Track inventory smoothly.
Designed for administrators and users inside one smart platform.
</p>

<a href="login.php"
class="btn-primary">

Login to Continue

</a>

</div>

</section>



<section class="features">

<div class="feature-box">

<h2>
Inventory Control
</h2>

<p>
Admins can add update and remove equipment records with real time availability tracking.
</p>

</div>


<div class="feature-box">

<h2>
Easy Rentals
</h2>

<p>
Users can search equipment by category and rent items instantly with due date tracking.
</p>

</div>


<div class="feature-box">

<h2>
Return Monitoring
</h2>

<p>
Return status updates automatically and overdue equipment can be identified quickly.
</p>

</div>

</section>


<?php include("includes/footer.php"); ?>


</body>

</html>