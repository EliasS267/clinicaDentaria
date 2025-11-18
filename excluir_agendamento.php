<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Exclui o agendamento com o ID informado
    $sql = "DELETE FROM agendamentos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Agendamento excluído com sucesso!";
    } else {
        echo "Erro ao excluir agendamento: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "ID do agendamento não informado.";
}
?>
