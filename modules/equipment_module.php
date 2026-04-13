<?php

include("../config/db.php");

function getEquipment()
{
global $conn;

$query="SELECT * FROM equipment";

return mysqli_query($conn,$query);
}


function deleteEquipment($id)
{
global $conn;

$query="DELETE FROM equipment WHERE id='$id'";

mysqli_query($conn,$query);
}

?>