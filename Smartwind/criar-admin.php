<?php
/**
 * Script para criar um usuário administrador padrão
 * Execute este arquivo uma vez para criar o admin
 * Depois pode deletar este arquivo por segurança
 */

require_once "conexao.php";

$mensagem = "";
$tipo = "";

// Verificar se o campo is_admin existe, se não, criar
$result = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'is_admin'");
if ($result->num_rows == 0) {
    $conn->query("ALTER TABLE `usuarios` ADD COLUMN `is_admin` TINYINT(1) DEFAULT 0 AFTER `senha`");
}

// Dados do admin padrão
$admin_email = "smartwind.official@gmail.com";
$admin_nome = "ADMINISTRADOR";
$admin_cpf = "12.345.678/0001-90";
$admin_senha = "smartwind@official13"; // SENHA PADRÃO - ALTERE AQUI SE DESEJAR
$admin_senha_hash = password_hash($admin_senha, PASSWORD_DEFAULT);

// Verificar se já existe um admin com este email
$stmt = $conn->prepare("SELECT id, is_admin FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Usuário já existe, apenas definir como admin
    $usuario = $result->fetch_assoc();
    $update_stmt = $conn->prepare("UPDATE usuarios SET is_admin = 1 WHERE id = ?");
    $update_stmt->bind_param("i", $usuario['id']);
    
    if ($update_stmt->execute()) {
        $mensagem = "Usuário admin já existia e foi atualizado como administrador!";
        $tipo = "sucesso";
    } else {
        $mensagem = "Erro ao atualizar: " . $conn->error;
        $tipo = "erro";
    }
} else {
    // Criar novo usuário admin
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, cpf_cnpj, senha, is_admin) VALUES (?, ?, ?, ?, 1)");
    $stmt->bind_param("ssss", $admin_nome, $admin_email, $admin_cpf, $admin_senha_hash);
    
    if ($stmt->execute()) {
        $mensagem = "Usuário administrador criado com sucesso!";
        $tipo = "sucesso";
    } else {
        $mensagem = "Erro ao criar admin: " . $conn->error;
        $tipo = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Administrador</title>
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
        .credenciais {
            background-color: #e7f3ff;
            border: 2px solid #1972c0;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .credenciais h4 {
            color: #1972c0;
            margin-bottom: 15px;
        }
        .credenciais p {
            margin: 8px 0;
            font-size: 16px;
        }
        .credenciais strong {
            color: #155a9a;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #1972c0;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #155a9a;
        }
        .aviso {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 4px;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Criar Administrador</h1>
        
        <?php if ($mensagem): ?>
            <div class="mensagem <?php echo $tipo; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($tipo == "sucesso"): ?>
            <div class="credenciais">
                <h4>📋 Credenciais de Acesso:</h4>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($admin_email); ?></p>
                <p><strong>Senha:</strong> <?php echo htmlspecialchars($admin_senha); ?></p>
            </div>
            
            <div class="aviso">
                <strong>⚠️ IMPORTANTE:</strong>
                <ul style="margin-top: 10px;">
                    <li>Anote estas credenciais em local seguro</li>
                    <li>Altere a senha após o primeiro login</li>
                    <li>Delete este arquivo (criar-admin.php) por segurança</li>
                </ul>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 30px;">
            <a href="login_p.php" class="btn">Fazer Login</a>
            <a href="crud-index.php" class="btn" style="background-color: #28a745;">Ir para Painel Admin</a>
        </div>
        
        <div style="margin-top: 30px; padding: 15px; background-color: #f8f9fa; border-radius: 4px; font-size: 14px;">
            <strong>ℹ️ Informação:</strong> Se você já tem um usuário cadastrado e quer torná-lo admin, 
            use o arquivo <a href="configurar-admin.php">configurar-admin.php</a> em vez deste.
        </div>
    </div>
</body>
</html>

