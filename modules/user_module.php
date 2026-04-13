<?php

include("../config/db.php");

function getUsers()
{
global $conn;

$query="SELECT * FROM users";

return mysqli_query($conn,$query);
}


function deleteUser($id)
{
global $conn;

$query="DELETE FROM users WHERE id='$id'";

mysqli_query($conn,$query);
}

?>