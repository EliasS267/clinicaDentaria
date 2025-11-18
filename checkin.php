<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

$id = $_GET['id'];

$sql = "UPDATE agendamentos SET status = 'Compareceu' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "✅ Check-in confirmado!";
} else {
    echo "Erro ao confirmar check-in.";
}

$stmt->close();
$conn->close();
?>
