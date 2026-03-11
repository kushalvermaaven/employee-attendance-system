<?php
session_start();
include("config/database.php");

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM employees WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

$row = mysqli_fetch_assoc($result);

$_SESSION['user_id'] = $row['id'];
$_SESSION['role'] = $row['role'];

if($row['role']=="admin"){
header("Location: admin/dashboard.php");
exit();
}

else{
header("Location: employee/dashboard.php");
exit();
}

}
else{
$error = "Invalid email or password";
}

}
?>

<link rel="stylesheet" href="assets/css/style.css">

<div style="display:flex;justify-content:center;align-items:center;height:100vh;">

<div style="background:white;padding:40px;width:350px;border-radius:8px;box-shadow:0 10px 25px rgba(0,0,0,0.1);">

<div style="text-align:center;margin-bottom:20px;">
<img src="assets/images/logo.png" height="60">
</div>

<h3 style="text-align:center">Employee Login</h3>

<?php
if(isset($error)){
echo "<p style='color:red'>$error</p>";
}
?>

<form method="POST">

<input type="email" name="email" placeholder="Email" style="width:100%;padding:10px;margin:10px 0">

<input type="password" name="password" placeholder="Password" style="width:100%;padding:10px;margin:10px 0">

<button name="login" class="btn btn-blue" style="width:100%">Login</button>

</form>

</div>
</div>