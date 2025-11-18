<?php include 'verificar_login.php'; ?>

<?php
include "conexao.php";

// Verifica se o formulário foi enviado corretamente
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    // Cálculo automático da idade
    $data_nasc = new DateTime($data_nascimento);
    $hoje = new DateTime();
    $idade = $hoje->diff($data_nasc)->y;

    // Upload da foto
    $foto_nome = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $pasta = "uploads/";
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        $foto_nome = uniqid() . "_" . basename($_FILES['foto']['name']);
        $caminho = $pasta . $foto_nome;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $caminho)) {
            echo "Erro ao enviar a foto.";
            exit;
        }
    }

    // Insere os dados no banco
    $sql = "INSERT INTO clientes (nome, telefone, data_nascimento, idade, foto)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssis", $nome, $telefone, $data_nascimento, $idade, $foto_nome);

    if ($stmt->execute()) {
        echo "Cliente cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Requisição inválida!";
}
?>
