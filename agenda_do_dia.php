<?php
include 'verificar_login.php';
?>
<?php
include "conexao.php";

// data atual
$hoje = date("Y-m-d");

// busca agendamentos
$sql = "
  SELECT a.id, a.cliente_id, c.nome AS cliente, c.telefone, a.data, a.hora, a.status
  FROM agendamentos a
  JOIN clientes c ON a.cliente_id = c.id
  WHERE a.data = '$hoje'
  ORDER BY a.hora ASC
";

$agendamentos = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agenda do Dia - Consultório Odontológico</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-image: url('fundo.jpg');
      background-size: cover;
      background-attachment: fixed;
      margin: 0;
      padding: 0;
    }

    .container {
      background: white;
      max-width: 900px;
      margin: 50px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    h2 {
      text-align: center;
      color: #1d6fa5;
      margin-bottom: 25px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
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

    .checkin-btn {
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 6px 10px;
      cursor: pointer;
    }

    .checkin-btn:hover {
      background-color: #45a049;
    }

    .reagendar-btn {
      background-color: #2196F3;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 6px 10px;
      cursor: pointer;
    }

    .reagendar-btn:hover {
      background-color: #1976D2;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Agenda do Dia (<?= date("d/m/Y") ?>)</h2>

    <?php if ($agendamentos->num_rows > 0) { ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Telefone</th>
            <th>Hora</th>
            <th>Status</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($a = $agendamentos->fetch_assoc()) { ?>
            <tr>
              <td><?= $a['id'] ?></td>
              <td><?= htmlspecialchars($a['cliente']) ?></td>
              <td><?= htmlspecialchars($a['telefone']) ?></td>
              <td><?= substr($a['hora'], 0, 5) ?></td>
              <td><?= $a['status'] ?: 'Pendente' ?></td>
              <td>
                <button class="checkin-btn" onclick="checkin(<?= $a['id'] ?>)">✅ Check-in</button>
                <button class="reagendar-btn" onclick="reagendar(<?= $a['cliente_id'] ?>)">🔁 Reagendar</button>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    <?php } else { ?>
      <p style="text-align:center; font-size:18px; color:#444;">Nenhum agendamento para hoje.</p>
    <?php } ?>

    <a href="index.php" class="voltar">⬅ Voltar</a>
  </div>

  <script>
  // função para abrir a página de pagamento
  function checkin(id_agendamento) {
    if (confirm("Confirmar o check-in e registrar o pagamento deste paciente?")) {
      // Redireciona para a página de pagamento, enviando o ID do agendamento
      window.location.href = "pagamento.php?id_agendamento=" + id_agendamento;
    }
  }
  //fim da  função para abrir a página de pagamento
  // Função para reagendar o paciente
  function reagendar(id_cliente) {
    window.location.href = "agendamentos.php?id_cliente=" + id_cliente;
  }

  // Atualiza automaticamente à meia-noite (mantido igual)
  function atualizarMeiaNoite() {
    const agora = new Date();
    const proximaMeiaNoite = new Date();
    proximaMeiaNoite.setHours(24, 0, 0, 0);
    const tempoRestante = proximaMeiaNoite - agora;
    setTimeout(() => location.reload(), tempoRestante);
  }
  atualizarMeiaNoite();
</script>

</body>
</html>
