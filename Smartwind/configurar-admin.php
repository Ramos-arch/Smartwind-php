<?php
/**
 * Script para configurar o campo is_admin na tabela usuarios
 * Execute este arquivo uma vez para adicionar o campo is_admin
 * Depois pode deletar este arquivo
 */

require_once "conexao.php";

$mensagem = "";
$tipo = "";

// Verificar se o campo já existe
$result = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'is_admin'");

if ($result->num_rows == 0) {
    // Adicionar o campo is_admin
    $sql = "ALTER TABLE `usuarios` ADD COLUMN `is_admin` TINYINT(1) DEFAULT 0 AFTER `senha`";
    
    if ($conn->query($sql)) {
        $mensagem = "Campo is_admin adicionado com sucesso!";
        $tipo = "sucesso";
    } else {
        $mensagem = "Erro ao adicionar campo: " . $conn->error;
        $tipo = "erro";
    }
} else {
    $mensagem = "O campo is_admin já existe na tabela.";
    $tipo = "info";
}

// Se foi passado um email via GET, definir como admin
if (isset($_GET['email']) && !empty($_GET['email'])) {
    $email = $conn->real_escape_string($_GET['email']);
    $sql = "UPDATE usuarios SET is_admin = 1 WHERE email = '$email'";
    
    if ($conn->query($sql)) {
        if ($conn->affected_rows > 0) {
            $mensagem .= " Usuário com email '$email' definido como administrador!";
        } else {
            $mensagem .= " Nenhum usuário encontrado com o email '$email'.";
        }
    } else {
        $mensagem .= " Erro ao definir admin: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
        }
        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .mensagem.sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .mensagem.erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .mensagem.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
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
        form {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Configuração de Administrador</h1>
        
        <?php if ($mensagem): ?>
            <div class="mensagem <?php echo $tipo; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>
        
        <h3>Definir Usuário como Administrador</h3>
        <p>Digite o email do usuário que deseja tornar administrador:</p>
        
        <form method="GET" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email do Usuário</label>
                <input type="email" class="form-control" id="email" name="email" required 
                       placeholder="exemplo@email.com">
            </div>
            <button type="submit" class="btn btn-primary">Definir como Admin</button>
        </form>
        
        <div style="margin-top: 30px;">
            <a href="crud-index.php" class="btn">Ir para Painel Admin</a>
            <a href="index.php" class="btn" style="background-color: #6c757d;">Voltar ao Site</a>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-radius: 4px;">
            <strong>⚠️ Importante:</strong> Após configurar, você pode deletar este arquivo (configurar-admin.php) por segurança.
        </div>
    </div>
</body>
</html>

