<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

// Busca todos os clientes ordenados por ID
$resultado = $conn->query("SELECT * FROM clientes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Clientes</title>
  <link rel="stylesheet" href="styles.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      background-size: cover;
      background-position: center;
      margin: 0;
      padding: 40px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 20px;
    }

    .container {
      background: white;
      max-width: 700px;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      color: #000;
    }

    .foto-container {
      background: white;
      width: 250px;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      text-align: center;
    }

    .foto-container img {
      width: 100%;
      border-radius: 10px;
      border: 2px solid #ccc;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
      color: #000;
    }

    th, td {
      border: 1px solid #000;
      padding: 10px;
      text-align: center;
      background-color: #fff;
    }

    th {
      background-color: #f0f0f0;
      color: #000;
    }

    tr:nth-child(even) {
      background-color: #fafafa;
    }

    button {
      padding: 6px 12px;
      margin: 2px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
      transition: 0.3s;
    }

    .editar {
      background-color: #ffb74d;
      color: #000;
    }

    .editar:hover { background-color: #ffa726; }

    .excluir {
      background-color: #e57373;
      color: white;
    }

    .excluir:hover { background-color: #ef5350; }

    .ver {
      background-color: #64b5f6;
      color: white;
    }

    .ver:hover { background-color: #42a5f5; }

    .voltar {
      display: inline-block;
      margin-top: 15px;
      padding: 8px 15px;
      background-color: #2196f3;
      color: white;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .voltar:hover { background-color: #1976d2; }

    /* Modal de Edição */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
  background: white;
  padding: 20px;
  border-radius: 10px;
  width: 350px;
  text-align: center;
  color: #000; /* fonte preta */
}
  

    .modal-content input {
      display: block;
      width: 100%;
      margin-bottom: 10px;
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .modal-content button {
      margin-top: 10px;
      background-color: #4caf50;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .fechar { background-color: #e57373; }

    .sem-foto {
      color: #999;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Lista de Clientes</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Telefone</th>
          <th>Idade</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $resultado->fetch_assoc()) { 
          // Calcula idade automaticamente se houver data de nascimento
          $idade = "";
          if (!empty($row['data_nascimento'])) {
              $nasc = new DateTime($row['data_nascimento']);
              $hoje = new DateTime();
              $idade = $hoje->diff($nasc)->y;
          }
        ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nome']) ?></td>
            <td><?= htmlspecialchars($row['telefone']) ?></td>
            <td><?= $idade !== "" ? $idade : "—" ?></td>
            <td>
              <button class="ver" onclick="verFoto('<?= $row['foto'] ?>', '<?= htmlspecialchars($row['nome']) ?>')"> Ver</button>
              <button class="editar" onclick="abrirModal(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nome']) ?>', '<?= htmlspecialchars($row['telefone']) ?>', '<?= $row['data_nascimento'] ?>')"> Editar</button>
              <button class="excluir" onclick="excluirCliente(<?= $row['id'] ?>)"> Excluir</button>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>

    <a href="index.php" class="voltar"> Voltar</a>
  </div>

  <div class="foto-container">
    <h3>Foto do Cliente</h3>
    <div id="fotoArea" class="sem-foto">Selecione um cliente</div>
  </div>

  <!-- Modal de Edição -->
  <div class="modal" id="modalEditar">
    <div class="modal-content">
      <h3>Editar Cliente</h3>
      <form id="formEditar" enctype="multipart/form-data">
        <input type="hidden" name="id" id="editId">
        <input type="text" name="nome" id="editNome" placeholder="Nome" required>
        <input type="text" name="telefone" id="editTelefone" placeholder="Telefone" required>
        <label>Data de Nascimento:</label>
        <input type="date" name="data_nascimento" id="editDataNascimento" required>
        <input type="file" name="foto" accept="image/*">
        <button type="submit">Salvar Alterações</button>
        <button type="button" class="fechar" onclick="fecharModal()">Cancelar</button>
      </form>
    </div>
  </div>

  <script>
  function verFoto(foto, nome) {
    const area = document.getElementById("fotoArea");
    if (foto && foto !== "null" && foto !== "") {
      area.innerHTML = `
        <img src="/Dentista/uploads/${foto}" alt="Foto de ${nome}" style="max-width:200px; border-radius:10px; margin-bottom:10px;">
        <p>${nome}</p>
      `;
    } else {
      area.innerHTML = `<p class="sem-foto">${nome} não possui foto cadastrada.</p>`;
    }
  }

  function excluirCliente(id) {
    if (confirm("Tem certeza que deseja excluir este cliente?")) {
      fetch("excluir_cliente.php?id=" + id)
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          location.reload();
        })
        .catch(err => alert("Erro ao excluir: " + err));
    }
  }

  function abrirModal(id, nome, telefone, data_nascimento) {
    document.getElementById("modalEditar").style.display = "flex";
    document.getElementById("editId").value = id;
    document.getElementById("editNome").value = nome;
    document.getElementById("editTelefone").value = telefone;
    document.getElementById("editDataNascimento").value = data_nascimento;
  }

  function fecharModal() {
    document.getElementById("modalEditar").style.display = "none";
  }

  document.getElementById("formEditar").addEventListener("submit", e => {
    e.preventDefault();
    const formData = new FormData(e.target);

    fetch("editar_cliente.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.text())
    .then(msg => {
      alert(msg);
      location.reload();
    })
    .catch(err => alert("Erro ao editar: " + err));
  });
  </script>
</body>
</html>
