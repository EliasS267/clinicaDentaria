<?php
include "conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $agendamento_id = $_POST['agendamento_id'] ?? '';
    $valor = $_POST['valor'] ?? '';
    $metodo_pagamento = $_POST['metodo_pagamento'] ?? '';
    $observacao = $_POST['observacao'] ?? '';

    if (empty($agendamento_id) || empty($valor) || empty($metodo_pagamento)) {
        echo "<script>alert('Preencha todos os campos obrigatórios!'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO pagamentos (agendamento_id, valor, metodo_pagamento, data_pagamento, observacao)
            VALUES (?, ?, ?, CURRENT_DATE, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erro ao preparar SQL: " . $conn->error);
    }

    $stmt->bind_param("idss", $agendamento_id, $valor, $metodo_pagamento, $observacao);

    if ($stmt->execute()) {
        echo "<script>
            alert('✅ Pagamento registrado com sucesso!');
            window.location.href = 'agenda_do_dia.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Erro ao registrar pagamento: " . $stmt->error . "');
            window.history.back();
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: agenda_do_dia.php");
    exit;
}
?>
