<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "loja";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Erro na conexão");
}
?>
