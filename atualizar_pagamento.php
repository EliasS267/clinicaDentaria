<?php
include 'verificar_login.php';
?>
<?php
include "conexao.php";

$id = $_POST['id'] ?? '';
$valor = $_POST['valor'] ?? '';
$metodo_pagamento = $_POST['metodo_pagamento'] ?? '';
$observacao = $_POST['observacao'] ?? '';

if (!$id) {
    echo "<script>alert('Pagamento não encontrado!'); window.location.href='relatorio_financeiro.php';</script>";
    exit;
}

$sql = "UPDATE pagamentos 
        SET valor = ?, metodo_pagamento = ?, observacao = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("dssi", $valor, $metodo_pagamento, $observacao, $id);

if ($stmt->execute()) {
    echo "<script>alert('Pagamento atualizado com sucesso!'); window.location.href='relatorio_financeiro.php';</script>";
} else {
    echo "<script>alert('Erro ao atualizar pagamento: {$stmt->error}'); window.location.href='relatorio_financeiro.php';</script>";
}
?>
