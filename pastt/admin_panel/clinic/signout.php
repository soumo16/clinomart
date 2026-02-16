<?php
error_reporting();
session_start();
$url = $_SESSION["base_url"] . 'clinic/index.php';
$_SESSION=array();
setcookie(session_name(),"",time()-3600);
session_destroy();

header("Location:$url");
?>