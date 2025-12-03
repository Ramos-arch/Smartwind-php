<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: login_p.php");
    exit;
}

require_once "funcoes-conteudo.php";
$conteudos = carregarConteudos("index");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartWind - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
    <?php include "header-crud.php"; ?>
    <a href="editar-conteudo.php?pagina=index" class="admin-edit-btn">✏️ Editar Conteúdo</a>
    
<div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">

    <div class="promo-image">
  <img src="_img/ar_condicionado.jpg" alt="Ar-condicionado SmartWind">
  
  <div class="promo-text">
    <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'carousel', 'slide1_titulo', 'EFICIÊNCIA, SUSTENTABILIDADE E ECONOMIZAR!')); ?></h2>
    <p>
<?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'carousel', 'slide1_texto', 'Perfeito para empresas que desejam conforto térmico e economia financeira. Com o ar-condicionado SmartWind alimentado a energia solar, sua empresa reduz significativamente a conta de luz e contribui para a sustentabilidade. do ecossistema. Maior eficiência energética e sustentabilidade para a sua empresa.'))); ?>
    </p>
  </div>
</div>

    </div>
    <div class="carousel-item">
 <div class="reason-image">
    <img src="_img/Intalação_de_ar_condicionado.jpeg" alt="Ar-condicionado SmartWind">

    <div class="reason-text">
  <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'carousel', 'slide2_titulo', 'POR QUE DECIDIMOS REALIZAR ESSA AÇÃO?')); ?></h2>
  <p> 
<?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'carousel', 'slide2_texto', 'Nossa proposta é promover uma transformação importante ao trocar a energia tradicional por uma alternativa mais eficiente e sustentável: a energia solar fotovoltaica. Essa mudança possibilita uma redução significativa de custos, além de oferecer maior independência energética. O investimento proporciona um retorno financeiro sustentável, simultaneamente produz benefícios ambientais de longa duração.'))); ?>
  </p>
</div>
</div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

</div>

<!-- Codigo do Video Container -->

<section class="video-container">
  <div class="video-text">
  <h2><?php echo htmlspecialchars(obterConteudo($conteudos, 'sobre', 'titulo', 'Sobre Nós')); ?></h2>
  <p><?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'sobre', 'texto', 'A Smart Wind é uma empresa especializada na instalação e manutenção de sistemas de ar-condicionado movidos a energia solar. Empregamos energia limpa em nossos serviços para diminuir os custos dos nossos clientes, assegurar a sustentabilidade e o conforto térmico, além de proporcionar condições energéticas mais vantajosas.'))); ?>
 </p>
</div>
    <div class="video">        
      <video controls width="250">
        <source src="_img/Pitch.mp4" type="video/mp4"/>
      </video>
    </div>
</section>


    <div id="hero-section">
        <!-- COLUNA ESQUERDA: Imagens e Elementos de Design -->
        <div class="image-column">
            <!-- Imagem principal (Unidades externas de AC) -->
            <div class="image-wrapper main-wrapper">
                <!-- Usando um placeholder com a cor escura de fundo da imagem -->
                <img src="_img/marks-img.png" alt="Técnico ajustando unidades externas de ar condicionado" class="main-image">
            </div>
        </div>

        <!-- COLUNA DIREITA: Conteúdo, Logos e CTA -->
        <div class="content-column">
            <h1>
                <?php echo htmlspecialchars(obterConteudo($conteudos, 'marcas', 'titulo', 'Marcas com qual TRABALHAMOS')); ?>
            </h1>

            <p>
                <?php echo nl2br(htmlspecialchars(obterConteudo($conteudos, 'marcas', 'texto', 'Somos habilitados em todas as marcas de ar-condicionado e ESPECIALIZADAS nas PRINCIPAIS MARCAS do mercado.'))); ?>
            </p>

            <!-- Slider de Logos das Marcas -->
            <div class="logo-slider-container">
                <div class="logo-slider">
                    <!-- Conjunto de Logos (Original) -->
                    <img src="_img/LG.png" alt="Logo LG">
                    <img src="_img/TCL.png" alt="Logo TCL">
                    <img src="_img/Electrolux-logo.png" alt="Logo Electrolux">
                    <img src="_img/fujitsu.png" alt="Logo Fujitsu">
                    <img src="_img/Samsung.png" alt="Logo Samsung">
                    <img src="_img/Daikin.png" alt="Logo Daikin">
                    <img src="_img/Agratto.png" alt="Logo Agratto">
                    <img src="_img/Springer.jpg" alt="Logo Springer">
                    <img src="_img/Komeco.png" alt="Logo Komeco">
                    <img src="_img/Hitachi.jpg" alt="Logo Hitachi">
                    <img src="_img/Rheem.jpg" alt="Logo Rheem">
                    <img src="_img/Elgin.png" alt="Logo Elgin">
                    
                    <!-- Conjunto de Logos (Duplicado para o loop infinito) -->
                    <img src="_img/LG.png" alt="Logo LG">
                    <img src="_img/TCL.png" alt="Logo TCL">
                    <img src="_img/Electrolux-logo.png" alt="Logo Electrolux">
                    <img src="_img/fujitsu.png" alt="Logo Fujitsu">
                    <img src="_img/Samsung.png" alt="Logo Samsung">
                    <img src="_img/Daikin.png" alt="Logo Daikin">
                    <img src="_img/Agratto.png" alt="Logo Agratto">
                    <img src="_img/Springer.jpg" alt="Logo Springer">
                    <img src="_img/Komeco.png" alt="Logo Komeco">
                    <img src="_img/Hitachi.jpg" alt="Logo Hitachi">
                    <img src="_img/Rheem.jpg" alt="Logo Rheem">
                    <img src="_img/Elgin.png" alt="Logo Elgin">
                </div>
            </div>

            <!-- Botão CTA (Call to Action) -->
            <button class="cta-button">
                <i class="fas fa-whatsapp"><a href="#">FAÇA UM ORÇAMENTO</a></i> 
            </button>
        </div>
    </div>

<br>

<!-- Codigo do rodapé -->

<?php include 'footer.php'; ?>

<script>
(function () {
  const slider = document.querySelector('.logo-slider');
  const container = document.querySelector('.logo-slider-container');
  if (!slider || !container) return;

  // Se já não estiver duplicado, duplica as crianças para permitir loop perfeito
  function ensureDuplicated() {
    if (slider.dataset.duplicated === '1') return;
    const original = Array.from(slider.children).map(n => n.cloneNode(true));
    original.forEach(n => slider.appendChild(n));
    slider.dataset.duplicated = '1';
  }

  // Calcula largura total do primeiro conjunto (considerando margens)
  function calcFirstSetWidth() {
    const children = Array.from(slider.children);
    // metadados: metade das crianças pertence ao primeiro conjunto após duplicação
    const half = children.length / 2;
    let width = 0;
    for (let i = 0; i < half; i++) {
      const r = children[i].getBoundingClientRect();
      // incluir margin-right (se houver)
      const style = getComputedStyle(children[i]);
      const mr = parseFloat(style.marginRight || 0);
      width += r.width + mr;
    }
    return Math.ceil(width);
  }

  // Cria/atualiza animação usando WAAPI
  let anim;
  function startAnimation() {
    // cancela animação anterior se existir
    if (anim) anim.cancel();

    const distance = calcFirstSetWidth();
    if (distance <= 0) return;

    // Define velocidade (px por segundo) — ajuste aqui se quiser mais rápido/lento
    const pxPerSecond = 100; // 100px/s por padrão
    const durationMs = Math.max(2000, Math.round((distance / pxPerSecond) * 1000));

    // Usa Web Animations API para animação linear e infinita
    anim = slider.animate(
      [
        { transform: 'translateX(0)' },
        { transform: `translateX(-${distance}px)` }
      ],
      {
        duration: durationMs,
        iterations: Infinity,
        easing: 'linear'
      }
    );

    // opcional: pausa ao passar o mouse
    container.addEventListener('mouseenter', () => anim.pause());
    container.addEventListener('mouseleave', () => anim.play());
  }

  // Recalcula no resize (com debounce)
  let resizeTimer;
  function onResize() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      // se o número de itens mudou (p.ex. imagens carregaram), re-cria tudo
      startAnimation();
    }, 150);
  }

  // Aguarda imagens carregarem para medidas precisas
  function onImagesLoaded(cb) {
    const imgs = Array.from(slider.querySelectorAll('img'));
    if (imgs.length === 0) return cb();
    let loaded = 0;
    imgs.forEach(img => {
      if (img.complete) {
        loaded++;
      } else {
        img.addEventListener('load', () => {
          loaded++;
          if (loaded === imgs.length) cb();
        }, { once: true });
        img.addEventListener('error', () => {
          loaded++;
          if (loaded === imgs.length) cb();
        }, { once: true });
      }
    });
    if (loaded === imgs.length) cb();
  }

  // Inicialização
  ensureDuplicated();
  onImagesLoaded(() => {
    startAnimation();
    window.addEventListener('resize', onResize);
  });

})();
</script>

</body>
</html>
