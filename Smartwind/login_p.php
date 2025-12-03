<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="_css/login2.css"> 
    <title>Tela de Login</title>
</head>
<body>

<!-- Codigo da barra de Navegacao -->
    <?php include "header.php"; ?>

<!-- Codigo do Formulario de Login -->
<div class="page-wrapper">

    <!-- Área do Formulário -->
    <div class="container">
        <div class="sub_container">

            <header class="header">
                <div class="titulo">
                    <h1>Login</h1>
                </div>
            </header>

            <form action="login.php" method="post">

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="text" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" required>
                </div>

                <button type="submit">Login</button>
            </form>

            <!-- Links abaixo do botão dentro do card -->
            <div class="Texto">
                <p>Não tem uma conta? <a href="cadastro.html">Cadastrar</a></p>
                <p>Logar como <a href="crud-index.html">Administrador</a></p>
            </div>

        </div>
    </div>

    <!-- Área da Imagem (lado direito) -->
    <div class="image-area"></div>

</div>




<!-- Codigo do rodapé -->
<?php include 'footer.php'; ?>

</body>
</html>