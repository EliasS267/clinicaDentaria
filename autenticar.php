<?php
session_start();

// usuário fixo (pode depois colocar no banco)
$usuario_correto = "keila";
$senha_correta = "dente123";

// Pega os valores enviados pelo formulário de login.php
$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

if ($usuario === $usuario_correto && $senha === $senha_correta) {
    $_SESSION['logado'] = true;
    header('Location: index.php');
    exit();
} else {
    echo "<script>
        alert('Usuário ou senha incorretos!');
        window.location.href = 'login.php';
    </script>";
    exit();
}
