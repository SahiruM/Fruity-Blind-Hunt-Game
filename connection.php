<?php /
$host="localhost"; $user="root"; $pass="2003"; $db="fruit_hunt";
$conn = new mysqli($host,$user,$pass,$db);
if($conn->connect_error) die("DB connection failed: ".$conn->connect_error);
?>
