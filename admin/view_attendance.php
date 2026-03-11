<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

$query = "
SELECT employees.name,
attendance.date,
attendance.check_in,
attendance.check_out
FROM attendance
JOIN employees
ON attendance.employee_id = employees.id
ORDER BY attendance.date DESC
";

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

<h2>Attendance Report</h2>

<table>

<tr>
<th>#</th>
<th>Employee</th>
<th>Date</th>
<th>Check In</th>
<th>Check Out</th>
<th>Status</th>
</tr>

<?php
$i = 1;

while($row = mysqli_fetch_assoc($result)){

$status = "Present";

if(empty($row['check_out'])){
$status = "Pending Checkout";
}

?>

<tr>

<td><?php echo $i++; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['date']; ?></td>

<td><?php echo $row['check_in']; ?></td>

<td><?php echo $row['check_out']; ?></td>

<td><?php echo $status; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</div>