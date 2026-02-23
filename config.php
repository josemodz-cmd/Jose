<?php
$conn = new mysqli("localhost","USUARIO_DB","PASSWORD_DB","NOMBRE_DB");
if($conn->connect_error){ die("DB Error"); }
session_start();
$conn->query("DELETE FROM keys_vip WHERE expires_at < NOW()");
?>