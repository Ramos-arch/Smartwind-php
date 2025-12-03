<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: login_p.php");
    exit;
}

require_once "conexao.php";

$mensagem = "";
$tipo_mensagem = "";

// Processar ações
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["acao"])) {
        $acao = $_POST["acao"];
        
        if ($acao == "criar") {
            $nome = trim($_POST["nome"]);
            $email = trim($_POST["email"]);
            $cpf_cnpj = trim($_POST["cpf_cnpj"]);
            $telefone = trim($_POST["telefone"]);
            $senha = trim($_POST["senha"]);
            
            // Validações
            if (empty($nome) || empty($email) || empty($cpf_cnpj) || empty($senha)) {
                $mensagem = "Preencha todos os campos obrigatórios!";
                $tipo_mensagem = "erro";
            } else {
                // Verificar se email já existe
                $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $mensagem = "Este email já está cadastrado!";
                    $tipo_mensagem = "erro";
                } else {
                    // Verificar se CPF/CNPJ já existe
                    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf_cnpj = ?");
                    $stmt->bind_param("s", $cpf_cnpj);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $mensagem = "Este CPF/CNPJ já está cadastrado!";
                        $tipo_mensagem = "erro";
                    } else {
                        // Criar usuário
                        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, cpf_cnpj, telefone, senha) VALUES (?, ?, ?, ?, ?)");
                        $stmt->bind_param("sssss", $nome, $email, $cpf_cnpj, $telefone, $senha_hash);
                        
                        if ($stmt->execute()) {
                            $mensagem = "Usuário criado com sucesso!";
                            $tipo_mensagem = "sucesso";
                        } else {
                            $mensagem = "Erro ao criar usuário: " . $conn->error;
                            $tipo_mensagem = "erro";
                        }
                    }
                }
            }
        }
        
        if ($acao == "editar") {
            $id = intval($_POST["id"]);
            $nome = trim($_POST["nome"]);
            $email = trim($_POST["email"]);
            $cpf_cnpj = trim($_POST["cpf_cnpj"]);
            $telefone = trim($_POST["telefone"]);
            $senha = trim($_POST["senha"]);
            
            // Validações
            if (empty($nome) || empty($email) || empty($cpf_cnpj)) {
                $mensagem = "Preencha todos os campos obrigatórios!";
                $tipo_mensagem = "erro";
            } else {
                // Verificar se email já existe em outro usuário
                $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
                $stmt->bind_param("si", $email, $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $mensagem = "Este email já está cadastrado para outro usuário!";
                    $tipo_mensagem = "erro";
                } else {
                    // Verificar se CPF/CNPJ já existe em outro usuário
                    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf_cnpj = ? AND id != ?");
                    $stmt->bind_param("si", $cpf_cnpj, $id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $mensagem = "Este CPF/CNPJ já está cadastrado para outro usuário!";
                        $tipo_mensagem = "erro";
                    } else {
                        // Atualizar usuário
                        if (!empty($senha)) {
                            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                            $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, cpf_cnpj = ?, telefone = ?, senha = ? WHERE id = ?");
                            $stmt->bind_param("sssssi", $nome, $email, $cpf_cnpj, $telefone, $senha_hash, $id);
                        } else {
                            $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, cpf_cnpj = ?, telefone = ? WHERE id = ?");
                            $stmt->bind_param("ssssi", $nome, $email, $cpf_cnpj, $telefone, $id);
                        }
                        
                        if ($stmt->execute()) {
                            $mensagem = "Usuário atualizado com sucesso!";
                            $tipo_mensagem = "sucesso";
                        } else {
                            $mensagem = "Erro ao atualizar usuário: " . $conn->error;
                            $tipo_mensagem = "erro";
                        }
                    }
                }
            }
        }
        
        if ($acao == "excluir") {
            $id = intval($_POST["id"]);
            
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensagem = "Usuário excluído com sucesso!";
                $tipo_mensagem = "sucesso";
            } else {
                $mensagem = "Erro ao excluir usuário: " . $conn->error;
                $tipo_mensagem = "erro";
            }
        }
    }
}

// Buscar usuários
$usuarios = [];
$result = $conn->query("SELECT id, nome, email, cpf_cnpj, telefone FROM usuarios ORDER BY id DESC");
if ($result) {
    $usuarios = $result->fetch_all(MYSQLI_ASSOC);
}

// Buscar usuário para edição
$usuario_edicao = null;
if (isset($_GET["editar"])) {
    $id_editar = intval($_GET["editar"]);
    $stmt = $conn->prepare("SELECT id, nome, email, cpf_cnpj, telefone FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id_editar);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $usuario_edicao = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuários - SmartWind</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="_css/homepage4.css">
    <link rel="stylesheet" href="_css/crud1.css">
    <style>
        /* Ajustar modal para aparecer abaixo do header */
        .modal {
            z-index: 10000 !important; /* Maior que o z-index do header (9999) */
        }
        
        .modal-dialog {
            margin-top: 100px !important; /* Espaçamento superior para não ser cortado pelo header */
            margin-bottom: 30px;
        }
        
        .modal-backdrop {
            z-index: 9999 !important; /* Atrás do modal mas na frente do header */
        }
        
        /* Garantir que o modal seja visível */
        .modal.show {
            display: block !important;
        }
        
        /* Mensagem de sucesso/erro */
        .mensagem {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: bold;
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
        
        /* Estilos do modal */
        .modal-content {
            border-radius: 8px;
        }
        .modal-header {
            background-color: #1972c0;
            color: white;
        }
        .form-label {
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-close {
            filter: invert(1);
        }
    </style>
</head>
<body>

<!-- Navegação -->
<?php include "header-crud.php"; ?>

<div class="table-container">
    <h1>Gerenciamento de Usuários</h1>
    
    <?php if ($mensagem): ?>
        <div class="mensagem <?php echo $tipo_mensagem; ?>">
            <?php echo htmlspecialchars($mensagem); ?>
        </div>
    <?php endif; ?>
    
    <div class="button-container">
        <button class="add" data-bs-toggle="modal" data-bs-target="#modalUsuario">Adicionar Usuário</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>CPF/CNPJ</th>
                <th>Telefone</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usuarios)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">Nenhum usuário cadastrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['cpf_cnpj']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['telefone'] ?? '-'); ?></td>
                        <td>
                            <button class="edit" onclick="editarUsuario(<?php echo $usuario['id']; ?>)">Editar</button>
                            <button class="delete" onclick="excluirUsuario(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['nome'], ENT_QUOTES); ?>')">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal para Adicionar/Editar Usuário -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="modalUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUsuarioLabel">
                    <?php echo $usuario_edicao ? 'Editar Usuário' : 'Adicionar Usuário'; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="acao" value="<?php echo $usuario_edicao ? 'editar' : 'criar'; ?>">
                    <?php if ($usuario_edicao): ?>
                        <input type="hidden" name="id" value="<?php echo $usuario_edicao['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="nome" name="nome" 
                               value="<?php echo $usuario_edicao ? htmlspecialchars($usuario_edicao['nome']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo $usuario_edicao ? htmlspecialchars($usuario_edicao['email']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="cpf_cnpj" class="form-label">CPF/CNPJ *</label>
                        <input type="text" class="form-control" id="cpf_cnpj" name="cpf_cnpj" 
                               value="<?php echo $usuario_edicao ? htmlspecialchars($usuario_edicao['cpf_cnpj']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control" id="telefone" name="telefone" 
                               value="<?php echo $usuario_edicao ? htmlspecialchars($usuario_edicao['telefone'] ?? '') : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="senha" class="form-label">
                            Senha <?php echo $usuario_edicao ? '(deixe em branco para manter a atual)' : '*'; ?>
                        </label>
                        <input type="password" class="form-control" id="senha" name="senha" 
                               <?php echo $usuario_edicao ? '' : 'required'; ?>>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Formulário oculto para exclusão -->
<form id="formExcluir" method="POST" action="" style="display: none;">
    <input type="hidden" name="acao" value="excluir">
    <input type="hidden" name="id" id="idExcluir">
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    <?php if ($usuario_edicao): ?>
        // Abrir modal automaticamente se estiver editando
        var modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
        modal.show();
    <?php endif; ?>
    
    function editarUsuario(id) {
        window.location.href = 'crud-usuarios.php?editar=' + id;
    }
    
    function excluirUsuario(id, nome) {
        if (confirm('Tem certeza que deseja excluir o usuário "' + nome + '"? Esta ação não pode ser desfeita.')) {
            document.getElementById('idExcluir').value = id;
            document.getElementById('formExcluir').submit();
        }
    }
    
    // Limpar formulário ao fechar modal (exceto quando estiver editando)
    var modalElement = document.getElementById('modalUsuario');
    modalElement.addEventListener('hidden.bs.modal', function () {
        <?php if (!$usuario_edicao): ?>
            document.querySelector('#modalUsuario form').reset();
        <?php else: ?>
            // Redirecionar para remover parâmetro de edição
            if (window.location.search.includes('editar')) {
                window.location.href = 'crud-usuarios.php';
            }
        <?php endif; ?>
    });
</script>

<!-- Rodapé -->
<?php include 'footer.php'; ?>

</body>
</html>

