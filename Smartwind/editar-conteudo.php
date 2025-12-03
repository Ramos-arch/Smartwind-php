<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: login_p.php");
    exit;
}

require_once "conexao.php";

$mensagem = "";
$tipo_mensagem = "";
$pagina = $_GET["pagina"] ?? "index";

// Processar salvamento
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["salvar"])) {
    $pagina = $_POST["pagina"];
    $conteudos = $_POST["conteudos"] ?? [];
    
    foreach ($conteudos as $chave => $valor) {
        list($secao, $campo) = explode("_", $chave, 2);
        $conteudo = trim($valor);
        
        // Verificar se já existe
        $stmt = $conn->prepare("SELECT id FROM conteudos_paginas WHERE pagina = ? AND secao = ? AND campo = ?");
        $stmt->bind_param("sss", $pagina, $secao, $campo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Atualizar
            $stmt = $conn->prepare("UPDATE conteudos_paginas SET conteudo = ? WHERE pagina = ? AND secao = ? AND campo = ?");
            $stmt->bind_param("ssss", $conteudo, $pagina, $secao, $campo);
        } else {
            // Inserir
            $stmt = $conn->prepare("INSERT INTO conteudos_paginas (pagina, secao, campo, conteudo) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $pagina, $secao, $campo, $conteudo);
        }
        
        if (!$stmt->execute()) {
            $mensagem = "Erro ao salvar: " . $conn->error;
            $tipo_mensagem = "erro";
            break;
        }
    }
    
    if (empty($mensagem)) {
        $mensagem = "Conteúdo salvo com sucesso!";
        $tipo_mensagem = "sucesso";
        // Redirecionar para recarregar os dados atualizados
        header("Location: editar-conteudo.php?pagina=" . urlencode($pagina) . "&salvo=1");
        exit;
    }
}

// Verificar se foi salvo com sucesso
if (isset($_GET['salvo']) && $_GET['salvo'] == '1') {
    $mensagem = "Conteúdo salvo com sucesso!";
    $tipo_mensagem = "sucesso";
}

// Buscar conteúdos da página
$conteudos = [];
$stmt = $conn->prepare("SELECT secao, campo, conteudo FROM conteudos_paginas WHERE pagina = ?");
$stmt->bind_param("s", $pagina);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $conteudos[$row["secao"] . "_" . $row["campo"]] = $row["conteudo"];
}

// Função para obter conteúdo
function getConteudo($conteudos, $secao, $campo, $padrao = "") {
    $chave = $secao . "_" . $campo;
    return isset($conteudos[$chave]) ? htmlspecialchars($conteudos[$chave]) : htmlspecialchars($padrao);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Conteúdo - <?php echo ucfirst($pagina); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="_css/homepage4.css">
    <link rel="stylesheet" href="_css/crud.css">
    <style>
        .container-edicao {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        .secao-edicao {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .secao-edicao h3 {
            color: #1972c0;
            margin-bottom: 20px;
            border-bottom: 2px solid #1972c0;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            display: block;
        }
        .form-group textarea {
            width: 100%;
            min-height: 100px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: Arial, sans-serif;
        }
        .form-group input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn-salvar {
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .btn-salvar:hover {
            background: #218838;
        }
        .btn-voltar {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-voltar:hover {
            background: #5a6268;
            color: white;
        }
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
    </style>
</head>
<body>

<?php include "header-crud.php"; ?>

<div class="container-edicao">
    <h1>Editar Conteúdo - <?php echo ucfirst($pagina); ?></h1>
    
    <?php if ($mensagem): ?>
        <div class="mensagem <?php echo $tipo_mensagem; ?>">
            <?php echo htmlspecialchars($mensagem); ?>
        </div>
    <?php endif; ?>
    
        <div style="margin-bottom: 20px;">
        <a href="crud-<?php echo $pagina; ?>.php" class="btn-voltar">← Voltar</a>
        <a href="editar-conteudo.php?pagina=index" class="btn-voltar" style="background: #1972c0;">Editar Index</a>
        <a href="editar-conteudo.php?pagina=produtos" class="btn-voltar" style="background: #1972c0;">Editar Produtos</a>
        <a href="editar-conteudo.php?pagina=contato" class="btn-voltar" style="background: #1972c0;">Editar Contato</a>
    </div>
    
    <form method="POST" action="">
        <input type="hidden" name="pagina" value="<?php echo htmlspecialchars($pagina); ?>">
        
        <?php if ($pagina == "index"): ?>
            
            <!-- Seção Carousel Slide 1 -->
            <div class="secao-edicao">
                <h3>Carousel - Slide 1</h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[carousel_slide1_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'carousel', 'slide1_titulo', 'EFICIÊNCIA, SUSTENTABILIDADE E ECONOMIZAR!'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto:</label>
                    <textarea name="conteudos[carousel_slide1_texto]"><?php echo getConteudo($conteudos, 'carousel', 'slide1_texto', 'Perfeito para empresas que desejam conforto térmico e economia financeira. Com o ar-condicionado SmartWind alimentado a energia solar, sua empresa reduz significativamente a conta de luz e contribui para a sustentabilidade. do ecossistema. Maior eficiência energética e sustentabilidade para a sua empresa.'); ?></textarea>
                </div>
            </div>
            
            <!-- Seção Carousel Slide 2 -->
            <div class="secao-edicao">
                <h3>Carousel - Slide 2</h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[carousel_slide2_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'carousel', 'slide2_titulo', 'POR QUE DECIDIMOS REALIZAR ESSA AÇÃO?'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto:</label>
                    <textarea name="conteudos[carousel_slide2_texto]"><?php echo getConteudo($conteudos, 'carousel', 'slide2_texto', 'Nossa proposta é promover uma transformação importante ao trocar a energia tradicional por uma alternativa mais eficiente e sustentável: a energia solar fotovoltaica. Essa mudança possibilita uma redução significativa de custos, além de oferecer maior independência energética. O investimento proporciona um retorno financeiro sustentável, simultaneamente produz benefícios ambientais de longa duração.'); ?></textarea>
                </div>
            </div>
            
            <!-- Seção Sobre Nós -->
            <div class="secao-edicao">
                <h3>Sobre Nós</h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[sobre_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'sobre', 'titulo', 'Sobre Nós'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto:</label>
                    <textarea name="conteudos[sobre_texto]"><?php echo getConteudo($conteudos, 'sobre', 'texto', 'A Smart Wind é uma empresa especializada na instalação e manutenção de sistemas de ar-condicionado movidos a energia solar. Empregamos energia limpa em nossos serviços para diminuir os custos dos nossos clientes, assegurar a sustentabilidade e o conforto térmico, além de proporcionar condições energéticas mais vantajosas.'); ?></textarea>
                </div>
            </div>
            
            <!-- Seção Marcas -->
            <div class="secao-edicao">
                <h3>Marcas</h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[marcas_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'marcas', 'titulo', 'Marcas com qual TRABALHAMOS'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto:</label>
                    <textarea name="conteudos[marcas_texto]"><?php echo getConteudo($conteudos, 'marcas', 'texto', 'Somos habilitados em todas as marcas de ar-condicionado e ESPECIALIZADAS nas PRINCIPAIS MARCAS do mercado.'); ?></textarea>
                </div>
            </div>
            
        <?php elseif ($pagina == "produtos"): ?>
            
            <?php for ($i = 1; $i <= 3; $i++): ?>
            <div class="secao-edicao">
                <h3>Plano <?php echo $i; ?></h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[plano<?php echo $i; ?>_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'plano' . $i, 'titulo'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto:</label>
                    <textarea name="conteudos[plano<?php echo $i; ?>_texto]"><?php echo getConteudo($conteudos, 'plano' . $i, 'texto'); ?></textarea>
                </div>
                <?php for ($j = 1; $j <= 4; $j++): ?>
                <div class="form-group">
                    <label>Item <?php echo $j; ?>:</label>
                    <input type="text" name="conteudos[plano<?php echo $i; ?>_item<?php echo $j; ?>]" 
                           value="<?php echo getConteudo($conteudos, 'plano' . $i, 'item' . $j); ?>">
                </div>
                <?php endfor; ?>
            </div>
            <?php endfor; ?>
            
        <?php elseif ($pagina == "contato"): ?>
            
            <!-- Seção Formulário -->
            <div class="secao-edicao">
                <h3>Formulário de Contato</h3>
                <div class="form-group">
                    <label>Título do Formulário:</label>
                    <input type="text" name="conteudos[formulario_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'titulo', 'Envie sua mensagem'); ?>">
                </div>
                <div class="form-group">
                    <label>Placeholder Nome:</label>
                    <input type="text" name="conteudos[formulario_placeholder_nome]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'placeholder_nome', 'Nome'); ?>">
                </div>
                <div class="form-group">
                    <label>Placeholder Email:</label>
                    <input type="text" name="conteudos[formulario_placeholder_email]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'placeholder_email', 'E-Mail'); ?>">
                </div>
                <div class="form-group">
                    <label>Placeholder Orçamento:</label>
                    <input type="text" name="conteudos[formulario_placeholder_orcamento]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'placeholder_orcamento', 'Orçamento Inicial (R$)'); ?>">
                </div>
                <div class="form-group">
                    <label>Placeholder Mensagem:</label>
                    <input type="text" name="conteudos[formulario_placeholder_mensagem]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'placeholder_mensagem', 'Digite uma mensagem...'); ?>">
                </div>
                <div class="form-group">
                    <label>Label Arquivo:</label>
                    <input type="text" name="conteudos[formulario_label_arquivo]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'label_arquivo', 'Envie seu arquivo:'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto do Botão:</label>
                    <input type="text" name="conteudos[formulario_botao_enviar]" 
                           value="<?php echo getConteudo($conteudos, 'formulario', 'botao_enviar', 'Enviar Mensagem'); ?>">
                </div>
            </div>
            
            <!-- Seção Informações -->
            <div class="secao-edicao">
                <h3>Informações de Contato</h3>
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="conteudos[info_titulo]" 
                           value="<?php echo getConteudo($conteudos, 'info', 'titulo', 'Smartwind'); ?>">
                </div>
                <div class="form-group">
                    <label>Texto de Introdução:</label>
                    <textarea name="conteudos[info_texto_intro]"><?php echo getConteudo($conteudos, 'info', 'texto_intro', 'Entre em contato conosco escolhendo qual a melhor forma, seja via telefone, e-mail ou formulário!'); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Endereço (use quebras de linha):</label>
                    <textarea name="conteudos[info_endereco]"><?php echo getConteudo($conteudos, 'info', 'endereco', "Av. Itália, 412\nJardim das Nações\nTaubaté / SP"); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="text" name="conteudos[info_email]" 
                           value="<?php echo getConteudo($conteudos, 'info', 'email', 'smartwind@gmail.com.br'); ?>">
                </div>
                <div class="form-group">
                    <label>WhatsApp:</label>
                    <input type="text" name="conteudos[info_whatsapp]" 
                           value="<?php echo getConteudo($conteudos, 'info', 'whatsapp', '(13) 3227-4067'); ?>">
                </div>
                <div class="form-group">
                    <label>Horário de Atendimento:</label>
                    <input type="text" name="conteudos[info_horario]" 
                           value="<?php echo getConteudo($conteudos, 'info', 'horario', 'Segunda a Sexta, das 08h00 às 18h00.'); ?>">
                </div>
            </div>
            
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" name="salvar" class="btn-salvar">💾 Salvar Alterações</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>

</body>
</html>

