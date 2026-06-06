<!DOCTYPE html>
<html lang="pt-BR">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title> Fundamentos de Banco de Dados com PHP </title>
 <link rel="stylesheet" href="formata-banco.css?v=10">
</head>

<body>

 <h1> PHP + MySQL - exercício 6 </h1>

 <!-- FORMULÁRIO: coleta os dados do projeto -->
 <form action="exerc6.php" method="post">

  <!-- FIELDSET 1: cadastro de projetos -->
  <fieldset>
   <legend>Módulo de cadastro de projetos</legend>

   <label>ID do projeto:</label> <br>
   <input type="number" name="id_projeto" min="1" autofocus> <br><br>

   <label>Orçamento do projeto:</label> <br>
   <input type="number" name="orcamento" min="0" step="0.01"> <br><br>

   <label>Data de início:</label> <br>
   <input type="date" name="data_inicio"> <br><br>

   <label>Número de horas necessárias:</label> <br>
   <input type="number" name="horas" min="0"> <br><br>

   <button name="cadastrar"> Cadastrar projeto </button>
  </fieldset>

  <!-- FIELDSET 2: listar projetos -->
  <fieldset>
   <legend>Listar ID e orçamento dos projetos cadastrados</legend>
   <button name="listar"> Listar projetos </button>
  </fieldset>

  <!-- FIELDSET 3: contar projetos posteriores a 01/01/2020 -->
  <fieldset>
   <legend>Mostrar quantidade de projetos com data posterior a 01/01/2020</legend>
   <button name="contar"> Mostrar quantidade </button>
  </fieldset>

  <!-- FIELDSET 4: excluir projetos com menos de 100 horas e orçamento inferior a R$1000 -->
  <fieldset>
   <legend>Excluir projetos com menos de 100 horas e orçamento inferior a R$1000,00</legend>
   <button name="excluir"> Excluir projetos </button>
  </fieldset>

 </form>

 <?php

  // PASSO 1: carregar os arquivos das classes
  require "criar-classe-banco-de-dados.inc.php";
  require "criar-classe-projetos.inc.php";

  // PASSO 2: criar o objeto do banco passando as configurações
  // parâmetros: servidor, usuário, senha, nome do banco, nome da tabela
  $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "projetos");

  // PASSO 3: abrir a conexão com o MySQL
  $conexao = $objBanco->criarConexao();

  // PASSO 4: criar o banco de dados se não existir
  $objBanco->criarBanco($conexao);

  // PASSO 5: selecionar o banco para usar
  $objBanco->abrirBanco($conexao);

  // PASSO 6: definir charset para suportar acentos
  $objBanco->definirCharset($conexao);

  // PASSO 7: criar a tabela de projetos se não existir
  $objBanco->criarTabela($conexao);

  // PASSO 8: criar o objeto de projetos
  $objProjeto = new Projetos();

  // PASSO 9: verificar qual botão foi clicado

  // --- BOTÃO CADASTRAR ---
  if(isset($_POST["cadastrar"])) {

   // PASSO 9.1: verificar se algum campo está vazio
   if(
    empty($_POST["id_projeto"]) ||
    empty($_POST["orcamento"]) ||
    empty($_POST["data_inicio"]) ||
    empty($_POST["horas"])
   ) {
    echo "<p class='erro'> Preencha todos os campos! </p>";

   } else {

    // PASSO 9.2: receber e limpar os dados do formulário
    $objProjeto->receberDadosForm($conexao);

    // PASSO 9.3: cadastrar o projeto no banco
    $objProjeto->cadastrar($conexao, $objBanco->nomeDaTabela);
   }
  }

  // --- BOTÃO LISTAR ---
  // PASSO 9.4: listar ID e orçamento de todos os projetos cadastrados
  if(isset($_POST["listar"])) {
   $objProjeto->listarProjetos($conexao, $objBanco->nomeDaTabela);
  }

  // --- BOTÃO CONTAR ---
  // PASSO 9.5: contar projetos com data posterior a 01/01/2020
  if(isset($_POST["contar"])) {
   $objProjeto->contarProjetosPosteriores($conexao, $objBanco->nomeDaTabela);
  }

  // --- BOTÃO EXCLUIR ---
  // PASSO 9.6: excluir projetos com menos de 100 horas e orçamento inferior a R$1000
  if(isset($_POST["excluir"])) {
   $objProjeto->excluirProjetos($conexao, $objBanco->nomeDaTabela);
  }

  // PASSO 10: fechar a conexão com o banco
  $objBanco->desconectar($conexao);

 ?>

</body>
</html>