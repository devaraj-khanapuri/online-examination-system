<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$subjects = mysqli_query($conn,"SELECT * FROM subjects");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="container">
<h3>Select Subject</h3>

<form method="get" action="exam.php">

<select name="subject_id" required>
<option value="">Select Subject</option>

<?php while($row=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['subject_name']; ?>
</option>
<?php } ?>

</select>

<br><br>
<button type="submit">Start Exam</button>

</form>
</div>