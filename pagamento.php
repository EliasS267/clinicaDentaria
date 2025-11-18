<?php
include 'verificar_login.php';
?>
<?php
include "conexao.php";

$id_agendamento = $_GET['id_agendamento'] ?? '';

if (!$id_agendamento) {
    echo "<script>alert('Agendamento não identificado!'); window.location.href='agenda_do_dia.php';</script>";
    exit;
}

// Buscar informações do agendamento e cliente
$sql = "SELECT a.id, c.nome, c.telefone, a.data, a.hora 
        FROM agendamentos a
        JOIN clientes c ON a.cliente_id = c.id
        WHERE a.id = $id_agendamento";
$result = $conn->query($sql);
$agendamento = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Pagamento - Consultório Odontológico</title>
  <style>
    body {
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: #f0f0f0;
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
      max-width: 600px;
      margin: 50px auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      color: #1d6fa5;
      margin-bottom: 25px;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    input, select, textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      margin-top: 5px;
    }
    button {
      background-color: #1d6fa5;
      color: white;
      border: none;
      border-radius: 5px;
      padding: 10px 15px;
      margin-top: 15px;
      cursor: pointer;
    }
    button:hover {
      background-color: #15527a;
    }
    .voltar {
      display: inline-block;
      margin-top: 15px;
      text-decoration: none;
      background-color: #999;
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
    }
    .voltar:hover {
      background-color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Registrar Pagamento</h2>

    <p><b>Cliente:</b> <?= htmlspecialchars($agendamento['nome']) ?></p>
    <p><b>Telefone:</b> <?= htmlspecialchars($agendamento['telefone']) ?></p>
    <p><b>Data:</b> <?= date('d/m/Y', strtotime($agendamento['data'])) ?> às <?= substr($agendamento['hora'], 0, 5) ?></p>

    <form action="salvar_pagamento.php" method="POST">
      <input type="hidden" name="agendamento_id" value="<?= $agendamento['id'] ?>">

      <label>Valor (R$)</label>
      <input type="number" name="valor" step="0.01" required>

      <label>Método de Pagamento</label>
      <select name="metodo_pagamento" required>
        <option value="">Selecione</option>
        <option value="Dinheiro">Dinheiro</option>
        <option value="Cartão">Débito</option>
        <option value="Cartão">Credito</option>
        <option value="Pix">Pix</option>
        <option value="Outro">Outro</option>
      </select>

      <label>Observações</label>
      <textarea name="observacao" rows="3"></textarea>

      <button type="submit">💰 Salvar Pagamento</button>
    </form>

    <a href="agenda_do_dia.php" class="voltar">⬅ Voltar à Agenda</a>
  </div>
</body>
</html>
