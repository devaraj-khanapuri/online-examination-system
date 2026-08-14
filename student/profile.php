<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$reg_no = $_SESSION['student'];

$q = mysqli_query($conn, "SELECT * FROM students WHERE reg_no='$reg_no'");
$row = mysqli_fetch_assoc($q);
?>

<link rel="stylesheet" href="../assets/css/common.css">

<?php include("../includes/navbar.php"); ?>

<div class="profile-box">
    <h2><i class="fa fa-user"></i> My Profile</h2>

    <p><b>Register No:</b> <?php echo $row['reg_no']; ?></p>
    <p><b>Name:</b> <?php echo $row['name']; ?></p>
    <p><b>College:</b> <?php echo $row['college']; ?></p>
</div>