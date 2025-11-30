<?php
include "conn.php";
mysqli_query($conn, "TRUNCATE TABLE students");
mysqli_query($conn, "TRUNCATE TABLE users_login");
header("Location: index.php");
exit;
?>
