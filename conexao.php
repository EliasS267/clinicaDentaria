<?php

date_default_timezone_set('America/Sao_Paulo');


$servidor = "localhost";
$usuario  = "root"; 
$senha    = "";     
$banco    = "dentista_db";


$conn = new mysqli($servidor, $usuario, $senha, $banco);


if ($conn->connect_error) {
    die("Erro ao conectar ao banco de dados.");
}


$conn->set_charset("utf8mb4");
?>
