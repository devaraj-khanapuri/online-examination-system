<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($q)==1){
        $_SESSION['admin']=$user;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Admin Login!";
    }
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/login.css">
<div class="container">
<h3>Admin Login</h3>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>