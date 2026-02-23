<?php
include "config.php";
if(!isset($_SESSION['admin'])){ header("Location: login.php"); }
?>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<canvas id="matrix"></canvas>
<div class="container">
<h1 class="glitch">MATRIX LICENSE SERVER</h1>

<div class="card">
<form action="generate.php" method="POST">
<select name="type">
<option>VIP</option>
<option>ULTRA</option>
<option>PREMIUM</option>
</select>
<select name="days">
<option value="1">1 Día</option>
<option value="7">7 Días</option>
<option value="30">30 Días</option>
<option value="365">365 Días</option>
</select>
<button>Generar Key</button>
</form>
</div>

<div class="card">
<h2>Keys</h2>
<?php
$res=$conn->query("SELECT * FROM keys_vip ORDER BY id DESC");
while($r=$res->fetch_assoc()){
echo "🔑 {$r['key_code']} | {$r['status']} 
<a href='revoke.php?id={$r['id']}'>❌</a><br>";
}
?>
</div>
</div>

<script>
const canvas=document.getElementById("matrix");
const ctx=canvas.getContext("2d");
canvas.height=window.innerHeight;
canvas.width=window.innerWidth;
const letters="01ABCDEFGHIJKLMNOPQRSTUVWXYZ";
const fontSize=14;
const columns=canvas.width/fontSize;
const drops=[];
for(let x=0;x<columns;x++){ drops[x]=1; }
function draw(){
ctx.fillStyle="rgba(0,0,0,0.05)";
ctx.fillRect(0,0,canvas.width,canvas.height);
ctx.fillStyle="#00ff00";
ctx.font=fontSize+"px monospace";
for(let i=0;i<drops.length;i++){
const text=letters.charAt(Math.floor(Math.random()*letters.length));
ctx.fillText(text,i*fontSize,drops[i]*fontSize);
if(drops[i]*fontSize>canvas.height&&Math.random()>0.975) drops[i]=0;
drops[i]++;
}
}
setInterval(draw,33);
</script>