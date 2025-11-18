<?php include 'verificar_login.php'; ?>

<?php
include 'conexao.php';

// Verifica se o ID foi recebido
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Prepara a exclusão
    $sql = "DELETE FROM clientes WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente excluído com sucesso!";
    } else {
        echo "Erro ao excluir: " . $conn->error;
    }
} else {
    echo "ID do cliente não recebido!";
}

$conn->close();
?>
