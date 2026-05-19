<?php
$password = "123456"; // password asli

$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
?>