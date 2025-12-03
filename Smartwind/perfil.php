<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login_p.php");
    exit;
}
?>

<h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
<p>Em breve você poderá editar seus dados, ver seu histórico, etc.</p>
