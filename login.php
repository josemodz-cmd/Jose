<?php
include "config.php";
if(isset($_POST['login'])){
$user=$_POST['username'];
$pass=$_POST['password'];
$q=$conn->query("SELECT * FROM admins WHERE username='$user'");
if($q->num_rows>0){
$row=$q->fetch_assoc();
if(password_verify($pass,$row['password'])){
$_SESSION['admin']=$user;
header("Location: dashboard.php");
}
}
}
?>
<link rel="stylesheet" href="style.css">
<div class="container">
<div class="card">
<h2>ADMIN LOGIN</h2>
<form method="POST">
<input name="username" placeholder="Usuario">
<input type="password" name="password" placeholder="Contraseña">
<button name="login">Entrar</button>
</form>
</div>
</div>