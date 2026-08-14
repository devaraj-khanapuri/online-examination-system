<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    // ✅ DEFINE VARIABLES FIRST
    $reg = $_POST['reg_no'];
    $name = $_POST['name'];

    // ✅ QUERY
    $q = mysqli_query($conn,"SELECT * FROM students 
    WHERE reg_no='$reg' AND LOWER(name)=LOWER('$name')");

    if(mysqli_num_rows($q)==1){

        $row = mysqli_fetch_assoc($q);

        $_SESSION['student'] = $row['reg_no'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['college'] = $row['college'] ?? "MCA Dept";

        header("Location: dashboard.php");

    } else {
        $error = "Invalid Register No or Name!";
    }
}
?>

<!--<link rel="stylesheet" href="../assets/css/common.css">-->
<link rel="stylesheet" href="../assets/css/login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!--<?php include("../includes/navbar.php"); ?> -->

<div class="container">

<h3>Student Login</h3>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="post">
<input type="text" name="reg_no" placeholder="Register Number" required>
<input type="text" name="name" placeholder="Name" required>

<button name="login">Login</button>
</form>

</div>