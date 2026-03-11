<?php
session_start();

if(!isset($_SESSION['user_id'])){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

$id = $_SESSION['user_id'];
$date = date("Y-m-d");

/* CHECK IN */

if(isset($_POST['checkin'])){

$check = mysqli_query($conn,"SELECT * FROM attendance 
WHERE employee_id='$id' AND date='$date'");

if(mysqli_num_rows($check)==0){

$time = date("H:i:s");

mysqli_query($conn,"INSERT INTO attendance(employee_id,date,check_in)
VALUES('$id','$date','$time')");

$message = "Check-In Successful";

}else{

$message = "You already checked in today";

}

}

/* CHECK OUT */

if(isset($_POST['checkout'])){

$time = date("H:i:s");

mysqli_query($conn,"UPDATE attendance
SET check_out='$time'
WHERE employee_id='$id' AND date='$date'");

$message = "Check-Out Successful";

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

<h3>Employee Panel</h3>

<a href="dashboard.php">Dashboard</a>

<a href="../logout.php">Logout</a>

</div>

<div class="main">

<h2>Employee Dashboard</h2>

<p>Welcome to Tanprish Dynamics Attendance System</p>

<?php
if(isset($message)){
echo "<p style='color:green'>$message</p>";
}
?>

<div style="display:flex;gap:20px;margin-top:30px">

<div style="background:white;padding:25px;border-radius:10px;width:220px;box-shadow:0 5px 15px rgba(0,0,0,0.05);text-align:center">

<h4>Check In</h4>

<form method="POST">
<button class="btn btn-green" name="checkin">Mark Entry</button>
</form>

</div>

<div style="background:white;padding:25px;border-radius:10px;width:220px;box-shadow:0 5px 15px rgba(0,0,0,0.05);text-align:center">

<h4>Check Out</h4>

<form method="POST">
<button class="btn btn-red" name="checkout">Mark Exit</button>
</form>

</div>

</div>

</div>

</div>