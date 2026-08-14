<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

$q = mysqli_query($conn, "SELECT results.*, students.name, students.college 
FROM results 
JOIN students ON results.reg_no = students.reg_no 
ORDER BY results.exam_date DESC");
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/table.css">

<?php include("../includes/navbar.php"); ?>

<h2 style="text-align:center;">All Student Results</h2>

<table>
<tr>
<th>Reg No</th>
<th>Name</th>
<th>College</th>
<th>Score</th>
<th>Total</th>
<th>%</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?php echo $row['reg_no']; ?></td>
<td><?php echo $row['student_name']; ?></td>
<td><?php echo $row['college_name']; ?></td>
<td><?php echo $row['score']; ?></td>
<td><?php echo $row['total']; ?></td>
<td><?php echo round($row['percentage'],2); ?>%</td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['exam_date']; ?></td>
</tr>
<?php } ?>

</table>