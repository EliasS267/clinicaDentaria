<?php include 'verificar_login.php'; ?>

<?php
include 'conexao.php';

// Consulta com JOIN para pegar nome do cliente junto do agendamento
$sql = "SELECT 
            a.id,
            a.id_cliente,
            c.nome AS nome_cliente,
            a.data_agendamento,
            a.hora_agendamento,
            a.status
        FROM agendamentos a
        INNER JOIN clientes c ON a.id_cliente = c.id
        ORDER BY a.data_agendamento, a.hora_agendamento";

$result = $conn->query($sql);

$agendamentos = array();

while ($row = $result->fetch_assoc()) {
    $agendamentos[] = $row;
}

echo json_encode($agendamentos);
?>
