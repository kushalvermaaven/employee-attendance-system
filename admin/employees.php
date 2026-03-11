<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

/* SEARCH */

$search = "";

if(isset($_GET['search'])){
$search = $_GET['search'];
}

/* QUERY */

$query = "SELECT * FROM employees 
WHERE role='employee' 
AND name LIKE '%$search%'";

$result = mysqli_query($conn,$query);
?>

<link rel="stylesheet" href="../assets/css/style.css">

<div class="header">

<div class="logo">
<img src="../assets/images/logo.png">
<h3>Tanprish Dynamics</h3>
</div>

<a href="../logout.php">Logout</a>

</div>

<div class="container">

<div class="sidebar">

<h3>HR Panel</h3>

<a href="dashboard.php">Dashboard</a>

<a href="add_employee.php">Add Employee</a>

<a href="employees.php">Employees</a>

<a href="view_attendance.php">Attendance</a>

<a href="../logout.php">Logout</a>

</div>

<div class="main">

<h2>Employee List</h2>

<!-- SEARCH FORM -->

<form method="GET" style="margin-bottom:20px;">

<input type="text" name="search" placeholder="Search employee" 
style="padding:10px;width:200px">

<button class="btn btn-blue">Search</button>

</form>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td>

<a class="btn btn-red"
href="delete_employee.php?id=<?php echo $row['id']; ?>">

Delete

</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>