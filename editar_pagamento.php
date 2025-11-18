<?php
include 'verificar_login.php';
?>
<?php
include "conexao.php";

$id = $_GET['id'] ?? '';

if (!$id) {
    echo "<script>alert('Pagamento não identificado!'); window.location.href='relatorio_financeiro.php';</script>";
    exit;
}

$sql = "SELECT * FROM pagamentos WHERE id = $id";
$result = $conn->query($sql);
$pagamento = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Pagamento</title>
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
      max-width: 500px;
      margin: auto;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    input, select, textarea {
      width: 100%;
      margin-bottom: 10px;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      background-color: #1d6fa5;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background-color: #15527a; }
    a { text-decoration: none; color: #555; display: inline-block; margin-top: 10px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Editar Pagamento</h2>
    <form action="atualizar_pagamento.php" method="POST">
      <input type="hidden" name="id" value="<?= $pagamento['id'] ?>">

      <label>Valor (R$):</label>
      <input type="number" name="valor" step="0.01" value="<?= $pagamento['valor'] ?>" required>

      <label>Método de Pagamento:</label>
      <select name="metodo_pagamento" required>
        <option value="Dinheiro" <?= $pagamento['metodo_pagamento'] == 'Dinheiro' ? 'selected' : '' ?>>Dinheiro</option>
        <option value="Cartão" <?= $pagamento['metodo_pagamento'] == 'Cartão' ? 'selected' : '' ?>>Cartão</option>
        <option value="Pix" <?= $pagamento['metodo_pagamento'] == 'Pix' ? 'selected' : '' ?>>Pix</option>
        <option value="Outro" <?= $pagamento['metodo_pagamento'] == 'Outro' ? 'selected' : '' ?>>Outro</option>
      </select>

      <label>Observações:</label>
      <textarea name="observacao" rows="3"><?= htmlspecialchars($pagamento['observacao']) ?></textarea>

      <button type="submit">💾 Salvar Alterações</button>
    </form>

    <a href="relatorio_financeiro.php">⬅ Voltar ao Relatório</a>
  </div>
</body>
</html>
