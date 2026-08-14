<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$reg_no = $_SESSION['student'];
$name = $_SESSION['name'];
$college = $_SESSION['college'];

$subject_id = $_POST['subject_id'];

/* Total MCQ Questions in selected subject */
$qTotal = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM questions
WHERE subject_id='$subject_id'
AND type='mcq'
");

$data = mysqli_fetch_assoc($qTotal);
$total = $data['total'];

$score = 0;

/* If no answers selected */
if(isset($_POST['ans'])){

    $answers = $_POST['ans'];

    foreach($answers as $qid => $ans){

        $q = mysqli_query($conn,
        "SELECT * FROM questions WHERE id='$qid'");

        $row = mysqli_fetch_assoc($q);

        if($row['type'] == 'mcq'){

            if($row['correct_option'] == $ans){
                $score++;
            }
        }

        // Theory answer evaluation can be added later
    }
}

$percentage = ($total > 0) ? ($score / $total) * 100 : 0;

$status = ($percentage >= 50) ? "PASS" : "FAIL";

/* Save Result */
mysqli_query($conn,"
INSERT INTO results
(reg_no, student_name, college_name, subject_id, score, total, percentage, status)
VALUES
('$reg_no','$name','$college','$subject_id','$score','$total','$percentage','$status')
");
?>

<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/result.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h2>Exam Result</h2>

<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Reg No:</b> <?php echo $reg_no; ?></p>
<p><b>College:</b> <?php echo $college; ?></p>

<hr>

<p><b>Total Questions:</b> <?php echo $total; ?></p>

<p><b>Correct Answers:</b> <?php echo $score; ?></p>

<p><b>Percentage:</b>
<?php echo round($percentage,2); ?>%
</p>

<p><b>Status:</b>
<?php echo $status; ?>
</p>

<br>

<button onclick="window.print()">
Download Result
</button>

</div>