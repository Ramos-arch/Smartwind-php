<?php
session_start();

if (!isset($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: ../login_p.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartWind</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="_css/homepage.css">
  <link rel="stylesheet" href="_css/crud.css">
</head>
<body>

<!-- Codigo da barra de Navegacao -->
<?php include "header-crud.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Database</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="table-container">
    <h1>CRUD Database</h1>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Sobrenome</th>
          <th>Email</th>
          <th>Telefone</th>
          <th>Endereço</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>João</td>
          <td>Figueira</td>
          <td>joão.figueira@gmail.com</td>
          <td>(12) 3625-4810</td>
          <td>Rua das Palmeiras, 245 – Jardim das Nações, Taubaté – SP</td>
          <td>
            <button class="edit">Edit</button>
            <button class="delete">Del</button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>Julía</td>
          <td>Scheneider</td>
          <td>julia.scheneider@gmail.com</td>
          <td>(12) 98142-7765</td>
          <td>Avenida Independência, 1030 – Centro, Taubaté – SP</td>
          <td>
            <button class="edit">Edit</button>
            <button class="delete">Del</button>
          </td>
        </tr>
        <tr>
          <td>3</td>
          <td>Andrea</td>
          <td>Jones</td>
          <td>adrea.jones@gmail.com</td>
          <td>(12) 3632-9058</td>
          <td>Rua Benedito Marcondes, 78 – Estiva, Taubaté – SP</td>
          <td>
            <button class="edit">Edit</button>
            <button class="delete">Del</button>
          </td>
        </tr>
          <tr>
          <td>4</td>
          <td>Janaína</td>
          <td>Abravanel</td>
          <td>janaina.abravanel@gmail.com</td>
          <td>(12) 99214-3387</td>
          <td>Rua Monteiro Lobato, 512 – Vila São José, Taubaté – SP</td>
          <td>
            <button class="edit">Edit</button>
            <button class="delete">Del</button>
          </td>
        </tr>
        <tr>
          <td>5</td>
          <td>Marcos</td>
          <td>Portugal</td>
          <td>marcos.portugal@gmail.com – SP</td>
          <td>(12) 3642-1196</td>
          <td>Avenida Itália, 1501 – Parque Três Marias, Taubaté – SP</td>
          <td>
            <button class="edit">Edit</button>
            <button class="delete">Del</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div class="button-container">
      <button class="download">Download CSV</button>
      <button class="add">Adicionar Item</button>
    </div>
  </div>

</body>
</html>





<!-- Codigo do rodapé -->
    <footer class="footer">
    <div class="footer-container">
    <div class="footer-about">
      <h3>SmartWind</h3>
      <p>Soluções inteligentes em climatização e energia solar para empresas que buscam eficiência e sustentabilidade.</p>
    </div>

    <div class="footer-links">
      <h4>Links Rápidos</h4>
      <ul>
      <li><a href="crud-index.php"><strong>Início</strong></a></li>
      <li><a href="crud-produtos.php"><strong>Planos</strong></a></li>
      <li><a href="crud-usuarios.php"><strong>Usuários</strong></a></li>
      </ul>
    </div>

    <div class="footer-contact">
      <h4>Contato</h4>
      <p>📞 (12) 99999-9999</p>
      <p>✉️ smartwind@gmail.com.br</p>
      <p>📍 Taubaté, SP</p>
      <ul> 
      <li><img id="whatsapp" src="_img/whatsapp.png"></li>
      <li><img id="instagram" src="_img/instagram.png"></li>
      <li><img id="twitter" src="_img/twitter.png"></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 SmartWind. Todos os direitos reservados.</p>
  </div>
</footer>
</body>
</html>


