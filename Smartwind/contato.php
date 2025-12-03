<?php
session_start();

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
            header('Location: contato.php');
            exit;
        }
    }

    // Se houver erros
    $_SESSION['flash'] = ['type'=>'error','msg'=>implode(' ', $errors)];
    header('Location: contato.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orçamento</title>
    <link rel="stylesheet" href="_css/orçamento2.css">
</head>
<body>
<?php include "header.php"; ?>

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
            <form action="contato.php" method="POST" enctype="multipart/form-data">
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
