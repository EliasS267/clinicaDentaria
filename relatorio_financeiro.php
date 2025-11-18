<?php
include "conexao.php";

// 🔹 Buscar todos os pagamentos com nome do cliente
$sql = "
    SELECT p.id, c.nome AS cliente, p.valor, p.metodo_pagamento, p.data_pagamento, p.observacao
    FROM pagamentos p
    JOIN agendamentos a ON p.agendamento_id = a.id
    JOIN clientes c ON a.cliente_id = c.id
    ORDER BY p.data_pagamento DESC
";
$result = $conn->query($sql);

// 🔹 Cálculos dos totais
$hoje = date('Y-m-d');
$inicioSemana = date('Y-m-d', strtotime('monday this week'));
$fimSemana = date('Y-m-d', strtotime('sunday this week'));
$inicioMes = date('Y-m-01');
$fimMes = date('Y-m-t');

$totalDia = $conn->query("SELECT SUM(valor) AS total FROM pagamentos WHERE data_pagamento = '$hoje'")->fetch_assoc()['total'] ?? 0;
$totalSemana = $conn->query("SELECT SUM(valor) AS total FROM pagamentos WHERE data_pagamento BETWEEN '$inicioSemana' AND '$fimSemana'")->fetch_assoc()['total'] ?? 0;
$totalMes = $conn->query("SELECT SUM(valor) AS total FROM pagamentos WHERE data_pagamento BETWEEN '$inicioMes' AND '$fimMes'")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatório Financeiro - Consultório Odontológico</title>
  <style>
    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: #ffffffff;
        background-image: url("fundo.jpg");
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
        font-family: Arial, sans-serif;
        color: rgba(0, 0, 0, 1);
    }

    .container {
      background: white;
      max-width: 1000px;
      margin: 40px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    h2 {
      text-align: center;
      color: #1d6fa5;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
      color: black;
    }

    th {
      background-color: #1d6fa5;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .totais {
      margin-top: 30px;
      background-color: #f1f9ff;
      padding: 15px;
      border-radius: 10px;
    }

    .totais h3 {
      color: #1d6fa5;
      margin-bottom: 10px;
    }

    .botoes a {
      text-decoration: none;
      padding: 5px 10px;
      border-radius: 5px;
      color: white;
      font-size: 14px;
      margin: 2px;
      display: inline-block;
    }

    .editar { background-color: #007bff; }
    .editar:hover { background-color: #0056b3; }

    .excluir { background-color: #dc3545; }
    .excluir:hover { background-color: #a71d2a; }

    .voltar {
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
      background-color: #1d6fa5;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      font-weight: bold;
    }

    .voltar:hover {
      background-color: #15527a;
    }
  </style>

  <script>
    function confirmarExclusao(id) {
      if (confirm("Tem certeza que deseja excluir este pagamento?")) {
        window.location.href = "excluir_pagamento.php?id=" + id;
      }
    }
  </script>
</head>
<body>
  <div class="container">
    <h2>💰 Relatório Financeiro</h2>

    <div class="totais">
      <h3>Totais</h3>
      <p><b>Hoje:</b> R$ <?= number_format($totalDia, 2, ',', '.') ?></p>
      <p><b>Semana:</b> R$ <?= number_format($totalSemana, 2, ',', '.') ?></p>
      <p><b>Mês:</b> R$ <?= number_format($totalMes, 2, ',', '.') ?></p>
    </div>

    <?php if ($result->num_rows > 0) { ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Valor (R$)</th>
            <th>Método</th>
            <th>Data</th>
            <th>Observação</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['cliente']) ?></td>
              <td><?= number_format($row['valor'], 2, ',', '.') ?></td>
              <td><?= htmlspecialchars($row['metodo_pagamento']) ?></td>
              <td><?= date('d/m/Y', strtotime($row['data_pagamento'])) ?></td>
              <td><?= htmlspecialchars($row['observacao'] ?: '-') ?></td>
              <td class="botoes">
                <a href="editar_pagamento.php?id=<?= $row['id'] ?>" class="editar">✏️ Editar</a>
                <a href="javascript:void(0)" class="excluir" onclick="confirmarExclusao(<?= $row['id'] ?>)">🗑️ Excluir</a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } else { ?>
      <p style="text-align:center; color:#555;">Nenhum pagamento registrado ainda.</p>
    <?php } ?>

    <a href="index.php" class="voltar">⬅ Voltar ao Menu</a>
  </div>
</body>
</html>
