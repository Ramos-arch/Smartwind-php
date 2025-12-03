<?php
// Arquivo temporário para definir sessão de admin (apenas para testes)
session_start();

// Define como administrador
$_SESSION["is_admin"] = 1;
$_SESSION["usuario_id"] = 999;
$_SESSION["usuario_nome"] = "Administrador";

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Login Admin - Temporário</title>
    <style>
    
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 { color: #1972c0; }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #1972c0;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #155a9a;
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>✓ Sessão de Admin Ativada</h1>
        <p>Sua sessão foi configurada como administrador.</p>
        <p><strong>IMPORTANTE:</strong> Este arquivo é apenas para testes. Remova-o em produção!</p>
        <a href='crud-usuarios.php' class='btn'>Acessar CRUD de Usuários</a>
    </div>
</body>
</html>";
?>

