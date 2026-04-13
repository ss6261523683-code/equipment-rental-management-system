<?php

session_start();

if($_SESSION['role']!="admin")
{
header("Location: ../login.php");
exit();
}

include("../config/db.php");

$message="";


/* DELETE USER */

if(isset($_GET['delete_user']))
{

$id=$_GET['delete_user'];

mysqli_query($conn,"DELETE FROM users WHERE id='$id'");

$message="User deleted successfully";

}


/* DELETE EQUIPMENT */

if(isset($_GET['delete_equipment']))
{

$id=$_GET['delete_equipment'];

mysqli_query($conn,"DELETE FROM equipment WHERE id='$id'");

$message="Equipment deleted successfully";

}


/* ADD USER */

if(isset($_POST['add_user']))
{

$name=$_POST['name'];

$email=$_POST['email'];

$password=$_POST['password'];

$role=$_POST['role'];

$check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check)>0)
{
$message="Email already exists";
}
else
{

mysqli_query($conn,

"INSERT INTO users
(name,email,username,password,role,status)
VALUES
('$name','$email','$email','$password','$role','active')"

);

$message="User added successfully";

}

}


/* UPDATE USER */

if(isset($_POST['update_user']))
{

$id=$_POST['user_id'];

$name=$_POST['name'];

$email=$_POST['email'];

$role=$_POST['role'];

$status=$_POST['status'];

mysqli_query($conn,

"UPDATE users SET
name='$name',
email='$email',
role='$role',
status='$status'
WHERE id='$id'"

);

$message="User updated successfully";

}


/* ADD EQUIPMENT */

if(isset($_POST['add_equipment']))
{

$name=$_POST['equipment_name'];

$category=$_POST['category'];

$quantity=$_POST['quantity'];

mysqli_query($conn,

"INSERT INTO equipment
(name,category,quantity,available_quantity)
VALUES
('$name','$category','$quantity','$quantity')"

);

$message="Equipment added successfully";

}


/* UPDATE EQUIPMENT */

if(isset($_POST['update_equipment']))
{

$id=$_POST['equipment_id'];

$name=$_POST['equipment_name'];

$category=$_POST['category'];

$quantity=$_POST['quantity'];

mysqli_query($conn,

"UPDATE equipment SET
name='$name',
category='$category',
quantity='$quantity',
available_quantity='$quantity'
WHERE id='$id'"

);

$message="Equipment updated successfully";

}


$users=mysqli_query($conn,"SELECT * FROM users");

$equipment=mysqli_query($conn,"SELECT * FROM equipment");

?>


<!DOCTYPE html>

<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/admin.css">

</head>

<body class="admin-body">


<div class="admin-header">

<div class="admin-title">
Equipment Rental Admin Panel
</div>

<a href="../logout.php" class="logout-btn">
Logout
</a>

</div>



<div class="admin-container">


<!-- USERS SECTION -->


<div class="admin-section">


<div class="section-title">
Users Management
</div>


<button class="primary-btn"
onclick="toggleUserForm()">
Add New User
</button>



<div id="userForm"
class="form-popup">


<form method="POST">

<input name="name"
placeholder="Full Name"
required>


<input name="email"
placeholder="Email"
required>


<input name="password"
placeholder="Password"
required>


<select name="role">

<option value="user">User</option>

<option value="admin">Admin</option>

</select>


<button name="add_user"
class="primary-btn">
Create User
</button>

</form>

</div>



<table class="admin-table">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Action</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($users))
{

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['name']."</td>

<td>".$row['email']."</td>

<td>".$row['role']."</td>

<td>".$row['status']."</td>

<td>

<button class='edit-btn'

onclick=\"openUserEditPanel(

'".$row['id']."',

'".$row['name']."',

'".$row['email']."',

'".$row['role']."',

'".$row['status']."'

)\">

Edit

</button>


<a class='delete-btn'

onclick=\"return confirm('Delete user?')\"

href='dashboard.php?delete_user=".$row['id']."'>

Delete

</a>

</td>

</tr>";

}

?>

</table>


</div>



<!-- USER EDIT PANEL -->


<div id="editUserPanel"
class="form-popup">


<form method="POST">

<input type="hidden"
name="user_id"
id="editUserId">


<input name="name"
id="editUserName"
required>


<input name="email"
id="editUserEmail"
required>


<select name="role"
id="editUserRole">

<option value="user">User</option>

<option value="admin">Admin</option>

</select>


<select name="status"
id="editUserStatus">

<option value="active">Active</option>

<option value="inactive">Inactive</option>

</select>


<button name="update_user"
class="primary-btn">

Update User

</button>

</form>

</div>



<!-- EQUIPMENT SECTION -->


<div class="admin-section">


<div class="section-title">
Equipment Management
</div>


<button class="primary-btn"
onclick="toggleEquipmentForm()">
Add Equipment
</button>



<div id="equipmentForm"
class="form-popup">


<form method="POST">

<input name="equipment_name"
placeholder="Equipment Name"
required>


<input name="category"
placeholder="Category"
required>


<input name="quantity"
placeholder="Quantity"
required>


<button name="add_equipment"
class="primary-btn">
Add Equipment
</button>

</form>

</div>



<table class="admin-table">

<tr>

<th>ID</th>
<th>Name</th>
<th>Category</th>
<th>Total</th>
<th>Available</th>
<th>Action</th>

</tr>


<?php

while($row=mysqli_fetch_assoc($equipment))
{

echo "

<tr>

<td>".$row['id']."</td>

<td>".$row['name']."</td>

<td>".$row['category']."</td>

<td>".$row['quantity']."</td>

<td>".$row['available_quantity']."</td>

<td>

<button class='edit-btn'

onclick=\"openEquipmentEditPanel(

'".$row['id']."',

'".$row['name']."',

'".$row['category']."',

'".$row['quantity']."'

)\">

Edit

</button>


<a class='delete-btn'

onclick=\"return confirm('Delete equipment?')\"

href='dashboard.php?delete_equipment=".$row['id']."'>

Delete

</a>

</td>

</tr>";

}

?>

</table>


</div>



<!-- EQUIPMENT EDIT PANEL -->


<div id="editEquipmentPanel"
class="form-popup">


<form method="POST">

<input type="hidden"
name="equipment_id"
id="editEquipmentId">


<input name="equipment_name"
id="editEquipmentName"
required>


<input name="category"
id="editEquipmentCategory"
required>


<input name="quantity"
id="editEquipmentQuantity"
required>


<button name="update_equipment"
class="primary-btn">

Update Equipment

</button>

</form>

</div>



</div>



<div id="toast"
class="toast">

<?php echo $message; ?>

</div>



<script>

function toggleUserForm()
{
let form=document.getElementById("userForm");
form.style.display=
form.style.display==="block"
? "none"
: "block";
}


function toggleEquipmentForm()
{
let form=document.getElementById("equipmentForm");
form.style.display=
form.style.display==="block"
? "none"
: "block";
}



function openUserEditPanel(id,name,email,role,status)
{

document.getElementById("editUserPanel").style.display="block";

document.getElementById("editUserId").value=id;

document.getElementById("editUserName").value=name;

document.getElementById("editUserEmail").value=email;

document.getElementById("editUserRole").value=role;

document.getElementById("editUserStatus").value=status;

}



function openEquipmentEditPanel(id,name,category,quantity)
{

document.getElementById("editEquipmentPanel").style.display="block";

document.getElementById("editEquipmentId").value=id;

document.getElementById("editEquipmentName").value=name;

document.getElementById("editEquipmentCategory").value=category;

document.getElementById("editEquipmentQuantity").value=quantity;

}



window.onload=function()
{

let message="<?php echo $message; ?>";

if(message!="")
{

let toast=document.getElementById("toast");

toast.classList.add("show");

setTimeout(()=>{

toast.classList.remove("show");

},3000);

}

}

</script>


</body>

</html>