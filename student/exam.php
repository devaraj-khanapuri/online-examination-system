<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$subject_id = $_GET['subject_id'];
$q = mysqli_query($conn,"SELECT * FROM questions WHERE subject_id='$subject_id'");
?>

<link rel="stylesheet" href="../assets/css/common.css">
<link rel="stylesheet" href="../assets/css/exam.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!--<?php include("../includes/navbar.php"); ?> -->

<div class="exam-container">

    <!-- TIMER -->
    <div class="timer">
        Time Left: <span id="time">10:00</span>
    </div>

    <!-- QUESTIONS -->
    <form method="post" action="result.php" onsubmit="return confirmSubmit()">
    <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">

    <div class="questions">

    <?php 
    $i = 1;
    while($row=mysqli_fetch_assoc($q)){ 
    ?>

    <div class="question-box" id="q<?php echo $i; ?>">
        <p><b>Q<?php echo $i; ?>. <?php echo $row['question']; ?></b></p>

        <?php if($row['type']=='mcq'){ ?>

            <label><input type="radio" name="ans[<?php echo $row['id']; ?>]" value="1"> <?php echo $row['option1']; ?></label><br>
            <label><input type="radio" name="ans[<?php echo $row['id']; ?>]" value="2"> <?php echo $row['option2']; ?></label><br>
            <label><input type="radio" name="ans[<?php echo $row['id']; ?>]" value="3"> <?php echo $row['option3']; ?></label><br>
            <label><input type="radio" name="ans[<?php echo $row['id']; ?>]" value="4"> <?php echo $row['option4']; ?></label>

        <?php } else { ?>

            <textarea name="ans[<?php echo $row['id']; ?>]" placeholder="Write your answer..."></textarea>

        <?php } ?>

    </div>

    <?php $i++; } ?>

    </div>

    <button type="submit">Submit Exam</button>
    </form>

</div>

<!-- JS -->
<script>

// TIMER (10 minutes)
let time = 600;

let timer = setInterval(function(){
    let min = Math.floor(time/60);
    let sec = time % 60;

    document.getElementById("time").innerHTML = 
        min + ":" + (sec < 10 ? "0"+sec : sec);

    time--;

    if(time < 0){
        clearInterval(timer);
        alert("Time Up! Auto submitting...");
        document.forms[0].submit();
    }
},1000);

// Confirm submit
function confirmSubmit(){
    return confirm("Are you sure you want to submit?");
}

</script>