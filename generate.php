<?php
include "config.php";
$type=$_POST['type'];
$days=$_POST['days'];
$key=$type."-".strtoupper(bin2hex(random_bytes(5)));
$expire=date("Y-m-d H:i:s",strtotime("+$days days"));
$conn->query("INSERT INTO keys_vip (key_code,type,expires_at) VALUES('$key','$type','$expire')");
header("Location: dashboard.php");
?>