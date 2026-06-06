<!DOCTYPE html>
<html lang="pt-BR">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title> Fundamentos de Banco de Dados com PHP </title>
 <link rel="stylesheet" href="formata-banco.css?v=10">
</head>

<body>

 <h1> PHP + MySQL - exercício 5 </h1>

 <!-- FORMULÁRIO: coleta os dados do livro -->
 <form action="exerc5.php" method="post">

  <!-- FIELDSET 1: cadastro de livros -->
  <fieldset>
   <legend>Módulo de cadastro de livros</legend>

   <label>ISBN do livro:</label> <br>
   <input type="text" name="isbn" autofocus><br><br>

   <label>Título do livro:</label> <br>
   <input type="text" name="titulo"> <br> <br>

   <label>Autor do livro:</label> <br>
   <input type="text" name="autor"> <br> <br>

   <label>Preço de venda do livro:</label> <br>
   <input type="number" name="preco" min="0" step="0.01"> <br> <br>

   <label>Data de lançamento do livro:</label> <br>
   <input type="date" name="data-lancamento"> <br> <br>

   <button name="cadastrar"> Cadastrar livro </button>
  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

  <!-- FIELDSET 2A: Alteração da data de lançamento -->

  <fieldset>

   <legend>Módulo de alteração da data de lançamento</legend>

   <label>Forneça o ISBN do livro:</label> <br>
   <input type="text" name="isbn-pesquisado"> <br><br>

   <label>Forneça a nova data de lançamento:</label> <br>
   <input type="date" name="data-alterada"> <br><br>

   <button name="alterar-data"> Alterar data de lançamento </button>

  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

  <!-- FIELDSET 2B: Alteração do título do livro -->

  <fieldset>

   <legend>Módulo de alteração do título do livro</legend>

   <label>Forneça o ISBN do livro:</label> <br>
   <input type="text" name="isbn-pesquisado"> <br><br>

   <label>Forneça o novo título do livro:</label> <br>
   <input type="text" name="titulo-alterado"> <br> <br>

   <button name="alterar-titulo">Alterar o título do livro</button>

  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

  <!-- FIELDSET 3: exclusão de livros com mais de 2 anos -->

  <fieldset>

   <legend>Módulo de exclusão para obras que tenham sido lançadas há mais de 2 anos</legend>
   <button name="excluir"> Excluir livros com mais de 2 anos </button>

  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

  <!-- FIELDSET 4: listagem de todos os livros -->

  <fieldset>

   <legend>Módulo de listagem dos dados de todos os livros cadastrados no banco de dados</legend>
   <button name="listar"> Listar livros </button>

  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

  <!-- FIELDSET 5: busca por autor -->

  <fieldset>

   <legend>Módulo de busca por autor</legend>

   <label>Forneça o nome do autor:</label> <br>
   <input type="text" name="autor-pesquisado"> <br><br>

   <button name="buscar-autor"> Buscar por autor </button>
   
  </fieldset>

<!----------------------------------------------------------------------------------------------------------------------->

 </form>

 <?php

  // PASSO 1: carregar os arquivos das classes
  require "criar-classe-banco-de-dados.inc.php";
  require "criar-classe-livros.inc.php";

  // PASSO 2: criar o objeto do banco passando as configurações
  // parâmetros: servidor, usuário, senha, nome do banco, nome da tabela
  $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "livros");

  // PASSO 3: abrir a conexão com o MySQL
  $conexao = $objBanco->criarConexao();

  // PASSO 4: criar o banco de dados se não existir
  $objBanco->criarBanco($conexao);

  // PASSO 5: selecionar o banco para usar
  $objBanco->abrirBanco($conexao);

  // PASSO 6: definir charset para suportar acentos
  $objBanco->definirCharset($conexao);

  // PASSO 7: criar a tabela de livros se não existir
  $objBanco->criarTabela($conexao);

  // PASSO 8: criar o objeto de livros
  $objLivro = new Livros();

// ---------------------------------------------------------------------------------------------------------------------------//

  // PASSO 9: verificar qual botão foi clicado

  // --- BOTÃO CADASTRAR ---

  if(isset($_POST["cadastrar"])) {

   // PASSO 9.1: verificar se algum campo está vazio
   if(empty($_POST["isbn"]) || empty($_POST["titulo"]) || empty($_POST["autor"]) || empty($_POST["preco"])
    || empty($_POST["data-lancamento"])) {
    echo "<p class='erro'> Preencha todos os campos! </p>";
   }

   // PASSO 9.2: receber e limpar os dados do formulário
   else {
    $objLivro->receberDadosForm($conexao);

    // PASSO 9.3: cadastrar o livro no banco
    $objLivro->cadastrar($conexao, $objBanco->nomeDaTabela);

    echo "<p class='sucesso'> Livro cadastrado com sucesso na base de dados. </p>";
   }
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // --- BOTÃO ALTERAR DATA ---

  if(isset($_POST['alterar-data'])) {

   // PASSO 9.4: verificar se o ISBN foi informado
   if(empty($_POST["isbn-pesquisado"])) {
    echo "<p class='erro'> Informe o ISBN do livro! </p>";
   }

   // PASSO 9.5: verificar se a nova data foi informada
   else if(empty($_POST["data-alterada"])) {
    echo "<p class='erro'> Informe a nova data de lançamento! </p>";
   }

   else {
    // PASSO 9.6: alterar a data de lançamento do livro
    $objLivro->alterarData($conexao, $objBanco->nomeDaTabela);
   }

  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // --- BOTÃO ALTERAR TÍTULO ---

  if(isset($_POST['alterar-titulo'])) {

   // PASSO 9.7: verificar se o ISBN foi informado
   if(empty($_POST["isbn-pesquisado"])) {
    echo "<p class='erro'> Informe o ISBN do livro! </p>";
   }

   // PASSO 9.8: verificar se o novo título foi informado
   else if(empty($_POST["titulo-alterado"])) {
    echo "<p class='erro'>Informe o novo título do livro! </p>";
   }

   else {
    // PASSO 9.9: alterar o título do livro
    $objLivro->alterarTitulo($conexao, $objBanco->nomeDaTabela);
   }

  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // --- BOTÃO EXCLUIR ---

  // PASSO 9.10: excluir livros lançados há mais de 2 anos
  if(isset($_POST['excluir'])) {
   $objLivro->excluirLivrosAntigos($conexao, $objBanco->nomeDaTabela);
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // --- BOTÃO LISTAR ---

  // PASSO 9.11: listar todos os livros cadastrados
  if(isset($_POST['listar'])) {
   $objLivro->listarLivros($conexao, $objBanco->nomeDaTabela);
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // --- BOTÃO BUSCAR POR AUTOR ---

  // PASSO 9.12: listar livros de um autor específico
  if(isset($_POST['buscar-autor'])) {
   if(empty($_POST["autor-pesquisado"])) {
    echo "<p class='erro'> Informe o nome do autor! </p>";
   } else {
    $objLivro->listarPorAutor($conexao, $objBanco->nomeDaTabela);
   }
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // PASSO 10: fechar a conexão com o banco
  $objBanco->desconectar($conexao);

 ?>

</body>
</html>
