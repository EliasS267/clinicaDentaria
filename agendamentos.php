<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

// Buscar clientes para o select
$clientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome ASC");

// Buscar agendamentos com nome do cliente
$agendamentos = $conn->query("
  SELECT a.id, c.nome AS cliente, a.data, a.hora
  FROM agendamentos a
  JOIN clientes c ON a.cliente_id = c.id
  ORDER BY a.data DESC, a.hora ASC
");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Agendamentos - Consultório Odontológico</title>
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
      max-width: 800px;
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

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
      margin-bottom: 30px;
    }

    select, input {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
    }

    button {
      background-color: #28a745;
      color: white;
      font-weight: bold;
      font-size: 16px;
      padding: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #218838;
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

    .acao {
      display: flex;
      justify-content: center;
      gap: 5px;
    }

    /* Botão Editar */
    .editar {
      background-color: #1d6fa5;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 5px 10px;
      cursor: pointer;
    }

    .editar:hover {
      background-color: #15527a;
    }

    /* Botão Excluir */
    .excluir {
      background-color: #e57373;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 5px 10px;
      cursor: pointer;
    }

    .excluir:hover {
      background-color: #d32f2f;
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
  </style>
</head>
<body>
  <div class="container">
    <h2>Agendar Consulta</h2>
      
    <!-- Formulário de Agendamento -->
    <form id="formAgendamento">
      <label>Cliente:</label>
      <select id="cliente_id" name="cliente_id" required>
        <option value="">Selecione um cliente</option>
        <?php while ($c = $clientes->fetch_assoc()) { ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
        <?php } ?>
      </select>

      <label>Data:</label>
      <input type="date" id="data" name="data" required>

      <label>Hora:</label>
      <input type="time" id="hora" name="hora" required>

      <button type="submit">Agendar</button>
    </form>
     <!-- fim do formulário de Agendamento -->

    <!-- lista de Agendamentos -->
    <h2>Lista de Agendamentos</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Cliente</th>
          <th>Data</th>
          <th>Hora</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody id="tabelaAgendamentos">
        <?php while ($a = $agendamentos->fetch_assoc()) { ?>
          <tr>
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['cliente']) ?></td>
            <td><?= date("d/m/Y", strtotime($a['data'])) ?></td>
            <td><?= substr($a['hora'], 0, 5) ?></td>
            <td class="acao">
              <button class="editar" onclick="editarAgendamento(<?= $a['id'] ?>)">Editar</button>
              <button class="excluir" onclick="excluirAgendamento(<?= $a['id'] ?>)">Excluir</button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <a href="index.php" class="voltar">⬅ Voltar</a>
  </div>
          <!-- fim da lista de Agendamentos -->
  <script>
    // Enviar novo agendamento
    document.getElementById("formAgendamento").addEventListener("submit", e => {
      e.preventDefault();

      const dados = new FormData(e.target);

      fetch("agendar.php", { method: "POST", body: dados })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          location.reload(); // Atualiza a lista
        });
    });

    // Excluir agendamento
    function excluirAgendamento(id) {
      if (confirm("Tem certeza que deseja excluir este agendamento?")) {
        fetch("excluir_agendamento.php?id=" + id)
          .then(res => res.text())
          .then(msg => {
            alert(msg);
            location.reload();
          });
      }
    }

    // Editar agendamento
    function editarAgendamento(id) {
      window.location.href = "editar_agendamento.php?id=" + id;
    }
  </script>
</body>
</html>
