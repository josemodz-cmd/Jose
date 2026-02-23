<?php
include "config.php";
$key=$_GET['key'];
$q=$conn->query("SELECT * FROM keys_vip WHERE key_code='$key' AND status='ACTIVA'");
if($q->num_rows>0){
$row=$q->fetch_assoc();
if(strtotime($row['expires_at'])>time()){
echo json_encode(["status"=>"VALIDA"]);
}else{
echo json_encode(["status"=>"EXPIRADA"]);
}
}else{
echo json_encode(["status"=>"INVALIDA"]);
}
?>