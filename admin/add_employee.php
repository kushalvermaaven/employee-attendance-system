<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO employees(name,email,password,role)
VALUES('$name','$email','$password','employee')";

mysqli_query($conn,$query);

$message = "Employee Added Successfully";
}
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

<h2>Add Employee</h2>

<?php
if(isset($message)){
echo "<p style='color:green'>$message</p>";
}
?>

<form method="POST" style="max-width:400px">

<input type="text" name="name" placeholder="Employee Name"
style="width:100%;padding:10px;margin:10px 0" required>

<input type="email" name="email" placeholder="Email"
style="width:100%;padding:10px;margin:10px 0" required>

<input type="password" name="password" placeholder="Password"
style="width:100%;padding:10px;margin:10px 0" required>

<button class="btn btn-blue" name="submit">Add Employee</button>

</form>

</div>

</div>