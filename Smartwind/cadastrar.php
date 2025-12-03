<?php
include('conexao.php');

// Receber os dados
$nome = $_POST['nome'];
$email = $_POST['email'];
$cpf_cnpj = $_POST['cpf_cnpj'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];
$confirmar = $_POST['confirmar'];

// Verifica se as senhas são iguais
if ($senha !== $confirmar) {
    die("As senhas não coincidem!");
}

// Criptografar senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Preparar e executar inserção
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, cpf_cnpj, telefone, senha) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nome, $email, $cpf_cnpj, $telefone, $senha_hash);

if ($stmt->execute()) {
    echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='login_p.php';</script>";
} else {
    echo "Erro: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

