<?php
include("../config/db.php");

if(isset($_POST['submit'])){
    $subject_id = $_POST['subject_id'];
    $question = $_POST['question'];
    $type = $_POST['type'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $correct_option = $_POST['correct_option'];

    $sql = "INSERT INTO questions (subject_id, question, type, option1, option2, option3, option4, correct_option) 
            VALUES ('$subject_id', '$question', '$type', '$option1', '$option2', '$option3', '$option4', '$correct_option')";
    mysqli_query($conn, $sql);
    $message = "Question Added Successfully!";
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<?php include("../includes/navbar.php"); ?>

<div class="container">
    <h3>Add New Question</h3>
    
    <?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>
    
    <form method="post">
        <select name="subject_id" required>
            <option value="">Select Subject</option>
            <?php
                $result = mysqli_query($conn, "SELECT * FROM subjects");
                while($row = mysqli_fetch_assoc($result)){
                    echo "<option value='".$row['id']."'>".$row['subject_name']."</option>";
                }
            ?>
        </select><br><br>

        <textarea name="question" placeholder="Enter Question" required></textarea><br><br>

        <select name="type" required>
            <option value="mcq">MCQ</option>
            <option value="theory">Theory</option>
        </select><br><br>

        <!-- MCQ Options -->
        <input type="text" name="option1" placeholder="Option 1" required><br>
        <input type="text" name="option2" placeholder="Option 2" required><br>
        <input type="text" name="option3" placeholder="Option 3" required><br>
        <input type="text" name="option4" placeholder="Option 4" required><br><br>

        <!-- Correct Option -->
        <input type="number" name="correct_option" min="1" max="4" placeholder="Correct Option (1-4)" required><br><br>

        <button type="submit" name="submit">Add Question</button>
    </form>
</div>