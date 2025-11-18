<?php include 'verificar_login.php'; ?>

<?php
header('Content-Type: application/json; charset=utf-8');

// Configuração da conexão
$servername = "localhost";
$username = "root";
$password = "";
$database = "dentista_db"; // troque se o nome do seu banco for outro

$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexão
if ($conn->connect_error) {
    echo json_encode(["erro" => "Falha na conexão: " . $conn->connect_error]);
    exit;
}

// Buscar todos os clientes (com foto, se existir)
$sql = "SELECT id, nome, telefone, idade, foto FROM clientes";
$result = $conn->query($sql);

$clientes = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Se existir o campo foto, formata o caminho completo
        if (!empty($row['foto'])) {
            $row['foto'] = 'uploads/' . $row['foto']; // pasta onde as fotos ficam
        }
        $clientes[] = $row;
    }
}

// Fecha conexão
$conn->close();

// Retorna o resultado em JSON
echo json_encode($clientes, JSON_UNESCAPED_UNICODE);
?>
