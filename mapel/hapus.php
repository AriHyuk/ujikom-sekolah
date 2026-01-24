<?php 
include "../config/koneksi.php"; 
mysqli_query($conn, "DELETE FROM matpel WHERE kd_matpel='$_GET[id]'"); 
header("location:index.php"); 
?> 