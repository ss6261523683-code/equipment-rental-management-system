<?php

include("../config/db.php");

function rentEquipment($user_id,$equipment_id)
{
global $conn;

$query="INSERT INTO rentals
(user_id,equipment_id,rent_date,due_date)
VALUES
('$user_id','$equipment_id',CURDATE(),DATE_ADD(CURDATE(),INTERVAL 5 DAY))";

mysqli_query($conn,$query);

mysqli_query($conn,
"UPDATE equipment
SET available_quantity=available_quantity-1
WHERE id='$equipment_id'");
}


function returnEquipment($rental_id,$equipment_id)
{
global $conn;

mysqli_query($conn,
"UPDATE rentals
SET status='returned',return_date=CURDATE()
WHERE id='$rental_id'");

mysqli_query($conn,
"UPDATE equipment
SET available_quantity=available_quantity+1
WHERE id='$equipment_id'");
}

?>