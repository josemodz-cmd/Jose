<?php
include "config.php";
$id=$_GET['id'];
$conn->query("UPDATE keys_vip SET status='REVOCADA' WHERE id='$id'");
header("Location: dashboard.php");
?>