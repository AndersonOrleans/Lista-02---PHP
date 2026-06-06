<!DOCTYPE html>
<html lang="pt-BR">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title> Fundamentos de Banco de Dados com PHP </title>
 <link rel="stylesheet" href="formata-banco.css?v=2">
</head>

<body>
 <h1> PHP + MySQL - exercício 2 </h1>

 <!-- FORMULÁRIO: coleta os dados do produto -->
 <form action="exerc2.php" method="post">
  <fieldset>
   <legend> Dados cadastrais do produto </legend>

   <label> ID do produto: </label> <br>
   <input type="text" name="id" autofocus> <br> <br>

   <label> Preço unitário: </label> <br>
   <input type="number" name="preco" min="0" step="0.01"> <br> <br>

   <label> Estoque: </label> <br>
   <input type="number" name="estoque" min="0"> <br> <br>

   <label> Classificação do produto: </label> <br>
   <label>
    <input type="radio" name="classific" value="Perecível"> Produto perecível
   </label><br>
   <label>
    <input type="radio" name="classific" value="Não-Perecível"> Produto não-perecível
   </label><br><br>

   <label> Descrição detalhada do produto: </label> <br>
   <textarea name="descricao" maxlength="500"></textarea>

   <div>
    <label> Escolha uma das operações a seguir: </label>
    <select name="operacoes">
     <option value="1"> Cadastrar produto no banco de dados </option>
     <option value="2"> Tabular dados dos produtos perecíveis </option>
     <option value="3"> Mostrar descrição (menor estoque) </option>
     <option value="4"> Calcular faturamento com venda de não-perecíveis </option>
    </select>

    <button name="enviar-operacao"> Executar operação selecionada </button>
   </div>
  </fieldset>
 </form>

 <?php

  // Verificando se os arquivos das classes existem antes de carregar
  if (!file_exists("criar-classe-banco-de-dados.inc.php")) {
    die("<p class='erro'>Erro: arquivo criar-classe-banco-de-dados.inc.php não encontrado!</p>");
  }

  if (!file_exists("criar-classe-produtos.inc.php")) {
    die("<p class='erro'>Erro: arquivo criar-classe-produtos.inc.php não encontrado!</p>");
  }

  // Arquivos encontrados, agora carregamos as classes
  require "criar-classe-banco-de-dados.inc.php";
  require "criar-classe-produtos.inc.php";

  // PASSO 1: criar o objeto do banco passando as configurações
  $objBanco = new BancoDeDados("localhost", "root", "", "CTDS", "produtos");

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

  // PASSO 7: criar o objeto de produtos
  $objProduto = new Produtos();

  // PASSO 8: verificar se o botão foi clicado
  if (isset($_POST['enviar-operacao'])) {

    // PASSO 8.1: pegar a operação selecionada no select
    $operacao = $_POST["operacoes"];

    // --- OPERAÇÃO 1: CADASTRAR PRODUTO ---
    if ($operacao == "1") {

      // PASSO 8.2: verificar se algum campo está vazio
      if (
        empty($_POST["id"])       ||
        empty($_POST["preco"])    ||
        empty($_POST["estoque"])  ||
        empty($_POST["classific"])||
        empty($_POST["descricao"])
      ) {
        echo "<p class='erro'> Preencha todos os campos! </p>";
      } else {

        // PASSO 8.3: receber e limpar os dados do formulário
        $objProduto->receberDadosForm($conexao);

        // PASSO 8.4: cadastrar o produto no banco
        $objProduto->cadastrar($conexao, $objBanco->nomeDaTabela);

        echo "<p class='sucesso'> Dados do produto cadastrados com sucesso na base de dados. </p>";
      }
    }

    // --- OPERAÇÃO 2: TABULAR PRODUTOS PERECÍVEIS ---
    // mostra todos os produtos perecíveis ordenados por estoque decrescente
    if ($operacao == "2") {
      $objProduto->tabularDados($conexao, $objBanco->nomeDaTabela);
    }

    // --- OPERAÇÃO 3: MOSTRAR DESCRIÇÃO DO MENOR ESTOQUE ---
    // mostra a descrição do produto com menor quantidade em estoque
    if ($operacao == "3") {
      $objProduto->mostrarDescricao($conexao, $objBanco->nomeDaTabela);
    }

    // --- OPERAÇÃO 4: CALCULAR FATURAMENTO DOS NÃO-PERECÍVEIS ---
    // calcula o faturamento total dos produtos não-perecíveis
    if ($operacao == "4") {
      $objProduto->calcularFaturamento($conexao, $objBanco->nomeDaTabela);
    }
  }

  // PASSO 9: fechar a conexão
  $objBanco->desconectar($conexao);

 ?>

</body>
</html>