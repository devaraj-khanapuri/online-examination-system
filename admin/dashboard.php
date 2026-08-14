<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/premium.css">

<div class="wrapper">

    <div class="sidebar">
        <h2>⚙ Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_subject.php">Add Subject</a>
        <a href="add_question.php">Add Question</a>
        <a href="view_results.php">View Results</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main">
        <h2>Admin Panel</h2>

        <div class="cards">

            <div class="card" onclick="location.href='add_subject.php'">
                <h3>📘 Add Subject</h3>
            </div>

            <div class="card" onclick="location.href='add_question.php'">
                <h3>❓ Add Question</h3>
            </div>

            <div class="card" onclick="location.href='view_results.php'">
                <h3>📊 View Results</h3>
            </div>

        </div>
    </div>

</div>