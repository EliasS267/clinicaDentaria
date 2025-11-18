<?php
include "conexao.php";

$id = $_GET['id'] ?? '';

if (!$id) {
    echo "<script>alert('Pagamento não identificado!'); window.location.href='relatorio_financeiro.php';</script>";
    exit;
}

$sql = "DELETE FROM pagamentos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Pagamento excluído com sucesso!'); window.location.href='relatorio_financeiro.php';</script>";
} else {
    echo "<script>alert('Erro ao excluir pagamento: {$stmt->error}'); window.location.href='relatorio_financeiro.php';</script>";
}
?>
