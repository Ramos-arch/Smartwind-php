<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="header">
    <nav>
        <a href="index.php">
            <img src="_img/logo.png" class="logo-img" />
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Início</a></li>
            <li><a href="produtos.php">Serviço</a></li>
            <li><a href="contato.php">Orçamento</a></li>

            <?php if (!isset($_SESSION['usuario_id'])): ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="cadastro.php">Cadastro</a></li>
            <?php else: ?>
                <li><a href="logout.php">Sair</a></li>
            <?php endif; ?>
        </ul>

        <?php if (isset($_SESSION['usuario_nome'])): ?>
            <ul class="perfil">
                <li>
                    <img src="_img/perfil.png" alt="Foto perfil">
                </li>
                <li>
                    <p><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></p>
                </li>
            </ul>
        <?php endif; ?>
    </nav>
</header>

