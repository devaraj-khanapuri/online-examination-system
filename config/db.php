<?php
$host = getenv("DB_HOST") ?: "localhost";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "";
$name = getenv("DB_NAME") ?: "mca_pro_exam";
$port = (int)(getenv("DB_PORT") ?: 3307);

$conn = mysqli_connect($host, $user, $pass, $name, $port);

if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}
?>
