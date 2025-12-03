<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: login_p.php");
    exit;
}

// Incluindo PHPMailer manualmente
require __DIR__ . '/phpmailer/src/PHPMailer.php';
require __DIR__ . '/phpmailer/src/SMTP.php';
require __DIR__ . '/phpmailer/src/Exception.php';

// Agora você pode usar:
$mail = new PHPMailer\PHPMailer\PHPMailer(true);

require_once "funcoes-conteudo.php";
$conteudos = carregarConteudos("contato");

// Flash message
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// =========================
// Funções auxiliares
// =========================
function limpa($v, $max=0){
    $v = trim($v);
    $v = strip_tags($v);
    $v = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    if ($max > 0 && mb_strlen($v) > $max) {
        $v = mb_substr($v, 0, $max);
    }
    return $v;
}

function tem_header_injection($str) {
    return preg_match("/[\r\n]|Content-Type:|Bcc:|Cc:/i", $str);
}

$errors = [];

// =========================
// Processamento do formulário
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome      = limpa($_POST['nome'] ?? '', 100);
    $email     = trim($_POST['email'] ?? '');
    $orcamento = limpa($_POST['orçamento'] ?? '', 100);
    $mensagem  = limpa($_POST['mensagem'] ?? '', 2000);

    if ($nome === '') { $errors[] = 'Preencha o nome.'; }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Informe um e-mail válido.'; }
    if ($orcamento === '') { $errors[] = 'Preencha o orçamento.'; }
    if ($mensagem === '') { $errors[] = 'Preencha a mensagem.'; }

    foreach ([$nome, $email, $orcamento] as $field) {
        if (tem_header_injection($field)) {
            $errors[] = 'Conteúdo inválido detectado.';
            break;
        }
    }

    if (empty($errors)) {

        $to = 'SEU_EMAIL@gmail.com';  // <-- e-mail que vai receber
        $subject = 'Novo pedido de orçamento recebido';

        $body_html = "
            <h2>Nova solicitação de orçamento</h2>
            <p><strong>Nome:</strong> {$nome}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Orçamento Inicial:</strong> R$ {$orcamento}</p>
            <p><strong>Mensagem:</strong><br>" . nl2br($mensagem) . "</p>
            <p><strong>Arquivo enviado:</strong> " . ($_FILES['arquivo']['name'] ?? 'Nenhum') . "</p>
            <hr>
            <p>Enviado em " . date('Y-m-d H:i:s') . "</p>
        ";

        $sent = false;


        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'smartwind.official@gmail.com';     // seu Gmail
            $mail->Password   = 'dgcr tflh pqxs qpow';       // senha de app
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom($email, 'Formulário SmartWind');
            $mail->addAddress($to='smartwind.official@gmail.com');
            $mail->addReplyTo($email, $nome);

            if (!empty($_FILES['arquivo']['tmp_name'])) {
                $mail->addAttachment($_FILES['arquivo']['tmp_name'], $_FILES['arquivo']['name']);
            }

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body_html;

            $mail->send();
            $sent = true;

        } catch (Exception $e) {
            $errors[] = 'Erro ao enviar via Gmail SMTP: ' . $mail->ErrorInfo;
        }

        if ($sent) {
            $_SESSION['flash'] = ['type'=>'success','msg'=>'Sua mensagem foi enviada com sucesso!'];
            header('Location: crud-contato.php');
            exit;
        }
    }

    // Se houver erros
    $_SESSION['flash'] = ['type'=>'error','msg'=>implode(' ', $errors)];
    header('Location: crud-contato.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento - CRUD</title>
    <link rel="stylesheet" href="_css/orçamento2.css">
    <style>
        .admin-edit-btn {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 10001;
            background: #1972c0;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .admin-edit-btn:hover {
            background: #155a9a;
            color: white;
        }
        .alerta {
            padding: 15px;
            margin: 20px auto;
            max-width: 1200px;
            border-radius: 4px;
            font-weight: bold;
        }
        .alerta.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alerta.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
<?php include "header-crud.php"; ?>
<a href="editar-conteudo.php?pagina=contato" class="admin-edit-btn">✏️ Editar Conteúdo</a>

<div class="container">
    <div class="top-image">
        <img src="_img/orçamento.png" alt="Atendimento">
    </div>

    <?php if ($flash): ?>
        <div class="alerta <?= $flash['type'] ?>">
            <?= htmlspecialchars($flash['msg'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="content">
        <div class="form-area">
            <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'titulo', 'Envie sua mensagem')); ?></h2>
            <form action="crud-contato.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="nome" placeholder="<?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'placeholder_nome', 'Nome')); ?>" required>
                <input type="email" name="email" placeholder="<?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'placeholder_email', 'E-Mail')); ?>" required>
                <input type="text" name="orçamento" placeholder="<?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'placeholder_orcamento', 'Orçamento Inicial (R$)')); ?>" required>
                <textarea name="mensagem" placeholder="<?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'placeholder_mensagem', 'Digite uma mensagem...')); ?>" required></textarea>
                <label class="file-label">
                    <?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'label_arquivo', 'Envie seu arquivo:')); ?>
                    <input type="file" name="arquivo">
                </label>
                <button type="submit" class="btn-enviar"><?php echo htmlspecialchars(obterConteudo($conteudos, 'formulario', 'botao_enviar', 'Enviar Mensagem')); ?></button>
            </form>
        </div>

        <div class="info-area">
            <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'info', 'titulo', 'Smartwind')); ?></h2>
            <p><?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'info', 'texto_intro', 'Entre em contato conosco escolhendo qual a melhor forma, seja via telefone, e-mail ou formulário!'))); ?></p>
            <p><strong>📍 Endereço:</strong><br>
                <?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'info', 'endereco', "Av. Itália, 412\nJardim das Nações\nTaubaté / SP"))); ?>
            </p>
            <p><strong>📧 E-mails:</strong><br>
                <?php echo htmlspecialchars(obterConteudo($conteudos, 'info', 'email', 'smartwind@gmail.com.br')); ?><br>
            </p>
            <p><strong>💬 WhatsApp:</strong><br>
                <?php echo htmlspecialchars(obterConteudo($conteudos, 'info', 'whatsapp', '(13) 3227-4067')); ?>
            </p>
            <p><strong>⏰ Horário de atendimento:</strong><br>
                <?php echo htmlspecialchars(obterConteudo($conteudos, 'info', 'horario', 'Segunda a Sexta, das 08h00 às 18h00.')); ?>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>

