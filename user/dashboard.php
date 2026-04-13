<?php

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="user")
{
header("Location: ../login.php");
exit();
}

include("../config/db.php");


$username=$_SESSION['username'];


/* fetch user id */

$user=mysqli_query($conn,
"SELECT * FROM users WHERE name='$username'");

$userData=mysqli_fetch_assoc($user);

$userId=$userData['id'];



/* RENT EQUIPMENT */

if(isset($_POST['rent']))
{

$equipmentId=$_POST['equipment_id'];

mysqli_query($conn,
"INSERT INTO rentals
(user_id,equipment_id,rent_date,due_date,status)
VALUES
('$userId','$equipmentId',
CURDATE(),
DATE_ADD(CURDATE(),INTERVAL 7 DAY),
'rented')");

mysqli_query($conn,
"UPDATE equipment
SET available_quantity=available_quantity-1
WHERE id='$equipmentId'");

echo "rent_success";

exit();

}



/* RETURN EQUIPMENT */

if(isset($_POST['return']))
{

$rentalId=$_POST['rental_id'];

$getEquip=mysqli_query($conn,
"SELECT equipment_id FROM rentals
WHERE id='$rentalId'");

$equip=mysqli_fetch_assoc($getEquip);

$equipmentId=$equip['equipment_id'];

mysqli_query($conn,
"UPDATE rentals
SET status='returned',
return_date=CURDATE()
WHERE id='$rentalId'");

mysqli_query($conn,
"UPDATE equipment
SET available_quantity=available_quantity+1
WHERE id='$equipmentId'");

echo "return_success";

exit();

}



/* AVAILABLE EQUIPMENT */

$equipment=mysqli_query($conn,
"SELECT * FROM equipment
WHERE available_quantity>0");



/* MY RENTALS */

$rentals=mysqli_query($conn,
"SELECT rentals.id,
equipment.name,
equipment.category,
rentals.due_date,
rentals.status
FROM rentals
JOIN equipment
ON rentals.equipment_id=equipment.id
WHERE rentals.user_id='$userId'
AND rentals.status='rented'");

?>

<!DOCTYPE html>

<html>

<head>

<title>User Dashboard</title>

<link rel="stylesheet"
href="../assets/css/user.css">

</head>

<body class="user-body">


<div class="user-header">

<div class="user-title">

User Equipment Dashboard

</div>

<a href="../logout.php"
class="logout-btn">

Logout

</a>

</div>



<div class="user-container">


<div class="section-card">


<div class="section-title">

Available Equipment

</div>


<input
type="text"
id="searchBox"
class="search-box"
placeholder="Search equipment by name or category..."
onkeyup="searchEquipment()"
>


<table class="user-table"
id="equipmentTable">

<tr>

<th>Name</th>
<th>Category</th>
<th>Available</th>
<th>Action</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($equipment))
{

echo "

<tr>

<td>".$row['name']."</td>

<td>".$row['category']."</td>

<td>".$row['available_quantity']."</td>

<td>

<button class='rent-btn'
onclick='rentEquipment(".$row['id'].")'>

Rent

</button>

</td>

</tr>";

}

?>


</table>


</div>




<div class="section-card">


<div class="section-title">

My Rentals

</div>


<table class="user-table">

<tr>

<th>Equipment</th>
<th>Category</th>
<th>Due Date</th>
<th>Status</th>
<th>Return</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($rentals))
{

echo "

<tr>

<td>".$row['name']."</td>

<td>".$row['category']."</td>

<td>".$row['due_date']."</td>

<td>".$row['status']."</td>

<td>

<button class='return-btn'
onclick='returnEquipment(".$row['id'].")'>

Return

</button>

</td>

</tr>";

}

?>


</table>


</div>


</div>



<div id="toast"
class="toast"></div>



<script>


function showToast(message)
{

let toast=document.getElementById("toast");

toast.innerText=message;

toast.classList.add("show");

setTimeout(()=>{

toast.classList.remove("show");

location.reload();

},2000);

}



/* SEARCH FUNCTION */

function searchEquipment()
{

let input=document.getElementById("searchBox");

let filter=input.value.toLowerCase();

let table=document.getElementById("equipmentTable");

let tr=table.getElementsByTagName("tr");


for(let i=1;i<tr.length;i++)
{

let name=tr[i].cells[0].innerText.toLowerCase();

let category=tr[i].cells[1].innerText.toLowerCase();


if(name.includes(filter) || category.includes(filter))
{
tr[i].style.display="";
}
else
{
tr[i].style.display="none";
}

}

}



/* RENT */

function rentEquipment(id)
{

fetch("dashboard.php",
{

method:"POST",

headers:
{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"rent=1&equipment_id="+id

})

.then(res=>res.text())

.then(data=>{

if(data==="rent_success")
{
showToast("Equipment rented successfully");
}

});

}



/* RETURN */

function returnEquipment(id)
{

fetch("dashboard.php",
{

method:"POST",

headers:
{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"return=1&rental_id="+id

})

.then(res=>res.text())

.then(data=>{

if(data==="return_success")
{
showToast("Equipment returned successfully");
}

});

}

</script>


</body>

</html>