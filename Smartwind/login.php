<?php

session_start();
include('conexao.php');

// Verifica se os campos foram enviados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = $_POST["email"] ?? '';
$senha = $_POST["senha"] ?? '';

    // Previne SQL Injection usando prepared statement
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();

        // Verifica a senha
        if (password_verify($senha, $usuario["senha"])) {
            // Cria sessão
            $_SESSION["usuario_id"] = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];
            
            // Verifica se é administrador (campo is_admin ou verificação alternativa)
            // Se o campo is_admin não existir, verifica se o email contém "admin"
            $is_admin = 0;
            if (isset($usuario["is_admin"])) {
                $is_admin = (int)$usuario["is_admin"];
            } else {
                // Fallback: verifica se email contém "admin" (temporário até adicionar campo)
                $is_admin = (stripos($email, "admin") !== false) ? 1 : 0;
            }
            
            $_SESSION["is_admin"] = $is_admin;
            
            // Redireciona baseado no tipo de usuário
            if ($is_admin == 1) {
                header("Location: crud-index.php"); // Admin vai para painel administrativo
            } else {
                header("Location: index.php"); // Usuário comum vai para página inicial
            }
            exit;
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='login_p.php';</script>";
        }
    } else {
        echo "<script>alert('Usuário não encontrado!'); window.location.href='login_p.php';</script>";
    }
} else {
    header("Location: login_p.php");
    exit;
}
?>
