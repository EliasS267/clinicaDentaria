<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "ep-purple-tooth-ad5odjhw-pooler.c-2.us-east-1.aws.neon.tech";
$port = "5432";
$dbname = "neondb";
$user = "neondb_owner";
$password = "npg_9GNeBgjhP8MK";
$endpoint = "ep-purple-tooth-ad5odjhw"; // sem o restante do pooler

$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password sslmode=require options=endpoint%3D$endpoint";

$conn = pg_connect($conn_string);

if (!$conn) {
    echo "❌ Erro ao conectar ao banco de dados!";
} else {
    echo "✅ Conexão com Neon realizada com sucesso!";
}
?>
