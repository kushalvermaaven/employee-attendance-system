<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

/* DATE */

$today = date("Y-m-d");

/* TOTAL EMPLOYEES */

$totalEmployees = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM employees WHERE role='employee'")
);

/* PRESENT TODAY */

$presentToday = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM attendance WHERE date='$today'")
);

/* ABSENT TODAY */

$absentToday = $totalEmployees - $presentToday;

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

<a href="../employee/dashboard.php">Mark My Attendance</a>

<a href="../logout.php">Logout</a>

</div>

<div class="main">

<h2>Admin Dashboard</h2>

<p>Welcome to Tanprish Dynamics Attendance System</p>

<div style="display:flex;gap:20px;margin-top:30px;flex-wrap:wrap;">

<!-- TOTAL EMPLOYEES -->

<div style="background:white;padding:25px;border-radius:10px;width:220px;box-shadow:0 5px 15px rgba(0,0,0,0.05);">

<h4>Total Employees</h4>

<h1><?php echo $totalEmployees; ?></h1>

</div>

<!-- PRESENT TODAY -->

<div style="background:white;padding:25px;border-radius:10px;width:220px;box-shadow:0 5px 15px rgba(0,0,0,0.05);">

<h4>Present Today</h4>

<h1><?php echo $presentToday; ?></h1>

</div>

<!-- ABSENT TODAY -->

<div style="background:white;padding:25px;border-radius:10px;width:220px;box-shadow:0 5px 15px rgba(0,0,0,0.05);">

<h4>Absent Today</h4>

<h1><?php echo $absentToday; ?></h1>

</div>

</div>

</div>

</div>