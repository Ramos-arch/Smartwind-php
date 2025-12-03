<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: login_p.php");
    exit;
}

require_once "funcoes-conteudo.php";
$conteudos = carregarConteudos("produtos");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planos - CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="_css/planos3.css">
    <link rel="stylesheet" href="_css/crud.css">
    <link rel="stylesheet" href="_css/homepage4.css">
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
    </style>
</head>
<body>

<!-- Codigo da barra de Navegacao -->
<?php include "header-crud.php"; ?>
<a href="editar-conteudo.php?pagina=produtos" class="admin-edit-btn">✏️ Editar Conteúdo</a>

    <h1 class="plans-title">Nosso Serviço</h1>
    <section class="plans-container">

        <div class="plan">
            <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano1', 'titulo', 'MANUTENÇÃO E INSTALAÇÃO')); ?></h2>
            <div class="promo-img">   
            <img src="_img/plano1.png" alt="Imagem Plano 1">
            </div>
       <div class="plan-text">
          <p>
              <?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'plano1', 'texto', 'Nosso plano oferece INSTALAÇÃO E MANUTENÇÃO dos aparelhos em sua empresa, garantindo tudo que sua empresa precisa para que os ar-condicionados de sua corporação mantenha-se em pleno funcionamento, utilizando-se da energia solar. Entrgando:'))); ?>
          </p>
        <ul>
        <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano1', 'item1', 'instalação especializada')); ?></li>
        <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano1', 'item2', 'manutenção a cada dois meses')); ?></li>
        <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano1', 'item3', 'revisão anual com limpeza')); ?></li>
        <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano1', 'item4', 'manutenção preventiva')); ?></li>
        </ul>
        </div>
        </div>

        <div class="plan">
            <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano2', 'titulo', 'PLACAS SOLARES')); ?></h2>
            <div class="promo-img">
            <img src="_img/plano2.png" alt="Imagem Plano 2">
        </div>
        <div class="plan-text">
            <p>
                <?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'plano2', 'texto', 'Além disso, o plano também inclui uma parceria da SmartWind com a empresa de eneriga solar de taubaté SOLAR FUTURO. Assim, empresas que assinarem nossos serviço, receberão descontos de até 30% na aquicisão de quaisquer placas solares com a empresa da SOLAR.'))); ?>
            </p>
            <ul>
            <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano2', 'item1', 'Parceria exclusiva com a SOLAR FUTURO')); ?></li>
            <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano2', 'item2', 'Descontos de até 30% na compra das placas')); ?></li>
            <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano2', 'item3', 'Atendimento especializado para empresas')); ?></li>
            <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano2', 'item4', 'Economia na implantação de energia solar')); ?></li>
            </ul>
            </div>

        </div>

        <div class="plan">
            <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano3', 'titulo', 'COMPRA DE AR-CONDICIONADO')); ?></h2>
            <div class="promo-img"> 
            <img src="_img/plano3.png" alt="Imagem Plano 3">
        </div>
          <div class="plan-text">
<p>
    <?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'plano3', 'texto', 'E por fim, o nosso serviço também oferece auxílio na COMPRA DE AR-CONDICIONADO, por meio de uma colaboração entre a SmartWind e a empresa TAUBATEAR. Assim, asqueles que assinarem o serviço receberão descontos exclusivos em todas as compras realizadas na TAUBATEAR.'))); ?>
</p>

<ul>
    <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano3', 'item1', 'Parceria oficial com a TAUBATEAR')); ?></li>
    <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano3', 'item2', 'Descontos exclusivos em todos os aparelhos')); ?></li>
    <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano3', 'item3', 'Facilidade na compra e suporte especializado')); ?></li>
    <li><?php echo htmlspecialchars(obterConteudo($conteudos, 'plano3', 'item4', 'Ideal para empresas renovarem a climatização')); ?></li>
</ul>
          </div> 
        </div>

    </section>

<div class="btn-container">
    <a href="contato.php" class="btn-final">Faça um Orçamento</a>
</div>
<br>

<!-- Codigo do rodapé -->
<?php include 'footer.php'; ?>

</body>
</html>
