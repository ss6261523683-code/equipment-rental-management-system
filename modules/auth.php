<?php

session_start();

function checkAdmin()
{
if($_SESSION['role']!="admin")
{
header("Location: ../login.php");
exit();
}
}

function checkUser()
{
if($_SESSION['role']!="user")
{
header("Location: ../login.php");
exit();
}
}

?>