<?php
$password = "sayang";
$new_hash = password_hash($password, PASSWORD_ARGON2ID);
echo $new_hash;
?>