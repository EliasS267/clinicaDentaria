<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST["cliente_id"];
    $data = $_POST["data"];
    $hora = $_POST["hora"];

    $sql = "INSERT INTO agendamentos (cliente_id, data, hora) VALUES ('$cliente_id', '$data', '$hora')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Agendamento realizado com sucesso!";
    } else {
        echo "❌ Erro ao agendar: " . $conn->error;
    }

    $conn->close();
}
?>
