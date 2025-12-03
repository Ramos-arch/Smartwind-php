<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="header">
    <nav>
        <a href="crud-index.php">
            <img src="_img/logo.png" class="logo-img" />
        </a>

        <ul class="nav-links">
            <li><a href="crud-index.php">Início</a></li>
            <li><a href="crud-produtos.php">Planos</a></li>
            <li><a href="crud-contato.php">Contato</a></li>
            <li><a href="crud-usuarios.php">Usuários</a></li>

            <?php if (!isset($_SESSION['usuario_id'])): ?>
                <li><a href="login_p.php">Login</a></li>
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
        <?php elseif (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
            <ul class="perfil">
                <li>
                    <img src="_img/perfil.png" alt="Foto perfil">
                </li>
                <li>
                    <p>Administrador</p>
                </li>
            </ul>
        <?php endif; ?>
    </nav>
</header>

