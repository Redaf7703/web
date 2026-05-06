<?php
$host='localhost';
$username='root';
$pwd='';
$db='impireal';
$con = new mysqli($host,$username,$pwd,$db);

// Check connection
if ($con -> connect_errno) {
  echo "Failed to connect to MySQL: " . $con -> connect_error;
  exit();
}
// echo '<h2>Connection Sucess</h2>';

date_default_timezone_set("Asia/Calcutta");

?>