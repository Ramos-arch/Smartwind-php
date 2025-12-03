<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="_css/cadastro1.css">
    <title>Tela de Cadastro</title>
</head>
<body>
<!-- Codigo da barra de Navegacao -->
<?php include('header.php'); ?>


<!-- Codigo do Formulario de Cadastro -->
      <div class="page-wrapper">

    <div class="container">
      <div class="sub_container"> 
        <header class="header">
            <div class="titulo">
                <h1>Cadastro</h1>
            </div>
        </header>

        <form action="cadastrar.php" method="POST">
          <div class="form1"> 
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="user" id="nome" name="nome" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required>
            </div> 
          </div>
          <div class="form2"> 
            <div class="form-group">
                <label for="cpf_cnpj">CPF/CNPJ</label>
                <input type="text" id="cpf_cnpj" name="cpf_cnpj" required>
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <div class="form-group">
                <label for="confirmar">Confirmar Senha</label>
                <input type="password" id="confirmar" name="confirmar" required>
            </div>
           </div>
            <button type="submit">Cadastrar</button>
        </form>
        </div>
    </div> 
     

    <!-- Área da Imagem -->
    <div class="image-area"></div>

</div>

 
<!-- Codigo do rodapé -->
<?php include 'footer.php'; ?>

</footer>
</body>
</html>