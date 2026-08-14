<?php
include("../config/db.php");

if(isset($_POST['submit'])){
    $subject_name = $_POST['subject_name'];
    mysqli_query($conn, "INSERT INTO subjects (subject_name) VALUES ('$subject_name')");
    $message = "Subject Added Successfully!";
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<?php include("../includes/navbar.php"); ?>

<div class="container">
    <h3>Add New Subject</h3>
    
    <?php if(isset($message)) echo "<p style='color:green;'>$message</p>"; ?>
    
    <form method="post">
        <input type="text" name="subject_name" placeholder="Enter Subject Name" required>
        <button type="submit" name="submit">Add Subject</button>
    </form>
</div>