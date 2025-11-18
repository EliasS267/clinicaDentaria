<?php include 'verificar_login.php'; ?>


<?php
include "conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $data_nascimento = $_POST['data_nascimento'];

    // Cálculo automático da idade
    $data_nasc = new DateTime($data_nascimento);
    $hoje = new DateTime();
    $idade = $hoje->diff($data_nasc)->y;

    // Diretório absoluto (garante que o caminho está correto)
    $diretorio = __DIR__ . "/uploads/";

    // Garante que a pasta exista
    if (!is_dir($diretorio)) {
        mkdir($diretorio, 0777, true);
    }

    $foto_nova = "";

    // Verifica se o usuário enviou uma nova imagem
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $extensao = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nome_arquivo = "cliente_" . time() . "." . $extensao;
        $caminho = $diretorio . $nome_arquivo;

        // Move a foto para a pasta uploads
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $caminho)) {
            $foto_nova = "uploads/" . $nome_arquivo;
        } else {
            echo "Erro ao mover o arquivo. Verifique as permissões da pasta uploads.";
            exit;
        }
    }

    // Atualiza os dados do cliente
    if ($foto_nova != "") {
        $sql = "UPDATE clientes SET nome=?, telefone=?, data_nascimento=?, idade=?, foto=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssisi", $nome, $telefone, $data_nascimento, $idade, $foto_nova, $id);
    } else {
        $sql = "UPDATE clientes SET nome=?, telefone=?, data_nascimento=?, idade=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssii", $nome, $telefone, $data_nascimento, $idade, $id);
    }

    if ($stmt->execute()) {
        echo "Cliente atualizado com sucesso!";
    } else {
        echo "Erro ao atualizar cliente: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Requisição inválida!";
}
?>
