<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$reg_no = $_SESSION['student'];

$q = mysqli_query($conn,"SELECT * FROM results WHERE reg_no='$reg_no' ORDER BY exam_date DESC");
?>

<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/table.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<?php include("../includes/navbar.php"); ?>

<h2 style="text-align:center;">My Exam History</h2>

<table>
<tr>
<th>Subject ID</th>
<th>Score</th>
<th>Total</th>
<th>%</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?php echo $row['subject_id']; ?></td>
<td><?php echo $row['score']; ?></td>
<td><?php echo $row['total']; ?></td>
<td><?php echo round($row['percentage'],2); ?>%</td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['exam_date']; ?></td>
</tr>
<?php } ?>

</table>

<canvas id="myChart" style="max-width:600px;margin:auto;"></canvas>
<?php
$scores = [];
$dates = [];

$q2 = mysqli_query($conn, "SELECT score, exam_date FROM results WHERE reg_no='$reg_no'");

while($r = mysqli_fetch_assoc($q2)){
    $scores[] = $r['score'];
    $dates[] = $r['exam_date'];
}
?>

<script>
var ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Performance',
            data: <?php echo json_encode($scores); ?>,
            borderWidth: 2
        }]
    }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>