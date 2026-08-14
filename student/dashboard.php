<?php
session_start();
if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/premium.css">

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>🎓 MCA</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="select_subject.php">Start Exam</a>
        <a href="history.php">My Results</a>
        <a href="../logout.php">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">
        <h2>Welcome, <?php echo $_SESSION['name']; ?> 👋</h2>

        <div class="cards">

            <div class="card" onclick="location.href='select_subject.php'">
                <h3>📝 Start Exam</h3>
                <p>Attempt your tests</p>
            </div>

            <div class="card" onclick="location.href='history.php'">
                <h3>📊 Results</h3>
                <p>View your performance</p>
            </div>

        </div>
    </div>

</div>