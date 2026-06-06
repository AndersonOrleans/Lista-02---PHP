<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Fundamentos de Banco de Dados com PHP </title>
  <link rel="stylesheet" href="formata-banco.css">
</head>

<body>

  <h1> PHP + MySQL - exercício 1 </h1>

  <!-- FORMULÁRIO: coleta os dados do aluno -->
  <form action="exerc1.php" method="post">
    <fieldset>
      <legend> Dados cadastrais do aluno </legend>

      <label> Aluno: </label> <br>
      <input type="text" name="aluno" autofocus> <br> <br>

      <label> Matrícula: </label> <br>
      <input type="text" name="matric"> <br> <br>

      <label> Média final de PRWII: </label> <br>
      <input type="number" name="media" min="0" max="10" step="0.1"> <br> <br>

      <div>
        <button name="cadastrar"> Cadastrar aluno </button>
        <button name="tabular"> Mostrar dados dos alunos cadastrados </button>
        <button name="contar"> Mostrar número de alunos aprovados </button>
      </div>

    </fieldset>
  </form>

  <?php

    // Verificando se os arquivos das classes existem antes de carregar
    if (!file_exists("banco-de-dados.php")) {
      die("<p style='color:red'>Erro: arquivo banco-de-dados.php não encontrado!</p>");
    }

    if (!file_exists("alunos.php")) {
      die("<p style='color:red'>Erro: arquivo alunos.php não encontrado!</p>");
    }

    // Arquivos encontrados, agora carregamos as classes
    require "banco-de-dados.php";
    require "alunos.php";

    // PASSO 1: criar o objeto do banco passando as configurações
    $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "alunos");

    // PASSO 2: abrir a conexão com o MySQL
    $conexao = $objBanco->criarConexao();

    // PASSO 3: criar o banco se não existir
    $objBanco->criarBanco($conexao);

    // PASSO 4: selecionar o banco
    $objBanco->abrirBanco($conexao);

    // PASSO 5: definir charset para suportar acentos
    $objBanco->definirCharset($conexao);

    // PASSO 6: criar a tabela se não existir
    $objBanco->criarTabela($conexao);

    // PASSO 7: criar o objeto de alunos
    $objAluno = new Alunos();

    // PASSO 8: verificar qual botão foi clicado

    // --- BOTÃO CADASTRAR ---
    if(isset($_POST["cadastrar"])) {

      // PASSO 8.1: receber e limpar os dados do formulário
      $objAluno->receberDadosForm($conexao);

      // PASSO 8.2: verificar se algum campo está vazio
      if(empty($objAluno->matricula) || empty($objAluno->nome) || empty($objAluno->mediaFinal)) {
        echo "<p style='color:red;'> Preencha todos os campos! </p>";
      }

      // PASSO 8.3: verificar se a matrícula já existe no banco
      else if($objAluno->matriculaExiste($conexao, $objBanco->nomeDaTabela)) {
        echo "<p style='color:red;'> Matrícula já cadastrada! </p>";
      }

      // PASSO 8.4: tudo certo, cadastrar o aluno
      else {
        $objAluno->cadastrar($conexao, $objBanco->nomeDaTabela);
        echo "<p> Dados do aluno cadastrados com sucesso na base de dados. </p>";
      }
    }

    // --- BOTÃO TABULAR ---
    if(isset($_POST["tabular"])) {

      // PASSO 8.5: mostrar todos os alunos em tabela
      $objAluno->tabularDados($conexao, $objBanco->nomeDaTabela);
    }

    // --- BOTÃO CONTAR ---
    if(isset($_POST["contar"])) {

      // PASSO 8.6: mostrar o número de alunos aprovados
      $objAluno->contarAprovados($conexao, $objBanco->nomeDaTabela);
    }

    // PASSO 9: fechar a conexão
    $objBanco->desconectar($conexao);

  ?>

</body>
</html>