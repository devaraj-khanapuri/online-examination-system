<nav class="navbar">
    <h2><i class="fa-solid fa-graduation-cap"></i> online Exam System</h2>

    <div class="nav-links">

<a href="/mca_pro_exam/index.php">Home</a>
6+
<?php if(isset($_SESSION['student'])){ ?>

<a href="/mca_pro_exam/student/dashboard.php">Dashboard</a>

<a href="/mca_pro_exam/student/profile.php">Profile</a>

<a href="/mca_pro_exam/student/history.php">Results</a>

<a href="/mca_pro_exam/student/logout.php">Logout</a>

<?php } else { ?>

<a href="/mca_pro_exam/student/login.php">Student Login</a>

<a href="/mca_pro_exam/admin/admin_login.php">Admin Login</a>

<?php } ?>

</div>
</nav>