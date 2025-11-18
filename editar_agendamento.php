<?php
include "conexao.php";

if (!isset($_GET['id'])) {
    echo "<script>alert('Agendamento não especificado.'); window.location='agendamentos.php';</script>";
    exit;
}


$id = $_GET['id'];

// Buscar dados do agendamento
$sql = "
    SELECT a.id, c.nome AS cliente, a.data, a.hora 
    FROM agendamentos a
    JOIN clientes c ON a.cliente_id = c.id
    WHERE a.id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script>alert('Agendamento não encontrado.'); window.location='agendamentos.php';</script>";
    exit;
}

$agendamento = $result->fetch_assoc();

// Atualizar agendamento
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = $_POST['data'];
    $hora = $_POST['hora'];

    $update = $conn->prepare("UPDATE agendamentos SET data = ?, hora = ? WHERE id = ?");
    $update->bind_param("ssi", $data, $hora, $id);

    if ($update->execute()) {
        echo "<script>alert('Agendamento atualizado com sucesso!'); window.location='agendamentos.php';</script>";
        exit;
    } else {
        echo "<script>alert('Erro ao atualizar agendamento.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Agendamento</title>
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
  color: rgb(255, 255, 255);
        }

        .container {
            background: white;
            width: 450px;
            margin: 60px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #1d6fa5;
        }

        label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 5px;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #1d6fa5;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #15527a;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background-color: #777;
            color: white;
            padding: 10px;
            border-radius: 8px;
        }

        .voltar:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Editar Agendamento</h2>

        <form method="POST">
            <label>Cliente</label>
            <input type="text" value="<?= htmlspecialchars($agendamento['cliente']) ?>" readonly>

            <label>Data</label>
            <input type="date" name="data" value="<?= $agendamento['data'] ?>" required>

            <label>Hora</label>
            <input type="time" name="hora" value="<?= $agendamento['hora'] ?>" required>

            <button type="submit">Salvar Alterações</button>
        </form>

        <a href="agendamentos.php" class="voltar">⬅ Voltar</a>
    </div>
</body>
</html>
