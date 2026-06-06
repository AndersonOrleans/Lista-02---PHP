<?php

class Livros {

  // atributos da classe
  public $isbn;
  public $titulo;
  public $autor;
  public $preco;
  public $dataLancamento;

  // FUNÇÃO 1: recebe os dados do formulário e limpa os valores
  function receberDadosForm($conexao) {
    $this->isbn           = trim($conexao->escape_string($_POST["isbn"]));
    $this->titulo         = trim($conexao->escape_string($_POST["titulo"]));
    $this->autor          = trim($conexao->escape_string($_POST["autor"]));
    $this->preco          = trim($conexao->escape_string($_POST["preco"]));
    $this->dataLancamento = trim($conexao->escape_string($_POST["data-lancamento"]));
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 2: cadastra o livro no banco de dados
  function cadastrar($conexao, $nomeDaTabela) {

    // especifica as colunas para evitar erro se a tabela tiver colunas diferentes
    $sql = "INSERT INTO $nomeDaTabela (isbn, titulo, autor, preco, data_lancamento) VALUES (
      '$this->isbn',
      '$this->titulo',
      '$this->autor',
       $this->preco,
      '$this->dataLancamento')";

    $conexao->query($sql) or die($conexao->error);
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 3A: altera a data de lançamento de um livro pelo ISBN
  function alterarData($conexao, $nomeDaTabela) {

    // PASSO 1: receber e limpar os dados do formulário de alteração
    $isbnPesquisado = trim($conexao->escape_string($_POST["isbn-pesquisado"]));
    $dataAlterada   = trim($conexao->escape_string($_POST["data-alterada"]));

    // PASSO 2: atualizar a data de lançamento onde o ISBN for igual
    $sql = "UPDATE $nomeDaTabela SET data_lancamento = '$dataAlterada' WHERE isbn = '$isbnPesquisado'";

    $conexao->query($sql) or die($conexao->error);

    // PASSO 3: verificar se o ISBN foi encontrado
    // affected_rows retorna 0 se nenhuma linha foi alterada
    if($conexao->affected_rows == 0) {
      echo "<p class='erro'> ISBN não encontrado na base de dados. </p>";
    }

    else {
      echo "<p class='sucesso'> A data de lançamento do livro de ISBN <span>$isbnPesquisado</span> foi alterada com sucesso. </p>";
    }

  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 3B: altera o título do livro pelo ISBN
  function alterarTitulo($conexao, $nomeDaTabela) {

    // PASSO 1: receber e limpar os dados do formulário de alteração
    $isbnPesquisado = trim($conexao->escape_string($_POST["isbn-pesquisado"]));
    $tituloAlterado = trim($conexao->escape_string($_POST["titulo-alterado"]));

    // PASSO 2: atualizar o título do livro onde o ISBN for igual
    $sql = "UPDATE $nomeDaTabela SET titulo = '$tituloAlterado' WHERE isbn = '$isbnPesquisado'";

    $conexao->query($sql) or die($conexao->error);

    // PASSO 3: verificar se o ISBN foi encontrado
    // affected_rows retorna 0 se nenhuma linha foi alterada
    if($conexao->affected_rows == 0) {
      echo "<p class='erro'> ISBN não encontrado na base de dados. </p>";
    }

    else {
      echo "<p class='sucesso'>O título do livro <span>$isbnPesquisado</span> foi alterado com sucesso. </p>";
    }

  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 4: exclui livros lançados há mais de 2 anos
  function excluirLivrosAntigos($conexao, $nomeDaTabela) {

    // PASSO 1: excluir livros cuja data de lançamento seja anterior a 2 anos atrás
    // DATE_SUB(CURDATE(), INTERVAL 2 YEAR) calcula a data de 2 anos atrás automaticamente
    $sql = "DELETE FROM $nomeDaTabela
            WHERE data_lancamento < DATE_SUB(CURDATE(), INTERVAL 2 YEAR)";

    $conexao->query($sql) or die($conexao->error);

    // PASSO 2: verificar quantos livros foram excluídos
    $registrosExcluidos = $conexao->affected_rows;

    // PASSO 3: mostrar o resultado da exclusão
    if($registrosExcluidos == 0) {
      echo "<p class='erro'> Nenhum livro lançado há mais de 2 anos foi encontrado. </p>";
    } else {
      echo "<p class='sucesso'> Foram excluídos <span>$registrosExcluidos</span> livro(s) lançado(s) há mais de 2 anos. </p>";
    }
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 5: lista todos os livros cadastrados ordenados pelo título
  function listarLivros($conexao, $nomeDaTabela) {

    // PASSO 1: buscar todos os livros ordenados pelo título em ordem alfabética
    $sql = "SELECT * FROM $nomeDaTabela ORDER BY titulo";
    $resultado = $conexao->query($sql) or die($conexao->error);

    // PASSO 2: verificar se existe algum livro cadastrado
    if($resultado->num_rows == 0) {
      echo "<p class='erro'> Não há livros cadastrados. </p>";

    } else {

      // PASSO 3: montar a tabela HTML com os dados
      echo "<table>";
      echo "<caption>Livros cadastrados</caption>";
      echo "<tr>
              <th>ISBN</th>
              <th>Título</th>
              <th>Autor</th>
              <th>Preço</th>
              <th>Data de lançamento</th>
            </tr>";

      // PASSO 4: montar uma linha para cada livro
      while($livro = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$livro['isbn']}</td>";
        echo "<td>{$livro['titulo']}</td>";
        echo "<td>{$livro['autor']}</td>";
        echo "<td>R$ {$livro['preco']}</td>";
        echo "<td>{$livro['data_lancamento']}</td>";
        echo "</tr>";
      }

      echo "</table>";
    }
  }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 6: lista livros de um autor específico ordenados pelo título
  function listarPorAutor($conexao, $nomeDaTabela) {

    // PASSO 1: receber e limpar o nome do autor
    $autorPesquisado = trim($conexao->escape_string($_POST["autor-pesquisado"]));

    // PASSO 2: buscar livros cujo autor contenha o nome informado
    // LIKE com % permite busca parcial (ex: "Silva" encontra "João Silva")
    $sql = "SELECT * FROM $nomeDaTabela WHERE autor LIKE '%$autorPesquisado%' ORDER BY titulo";
    $resultado = $conexao->query($sql) or die($conexao->error);

    // PASSO 3: verificar se encontrou algum livro
    if($resultado->num_rows == 0) {
      echo "<p class='erro'> Nenhum livro encontrado para o autor informado. </p>";

    } else {

      // PASSO 4: montar a tabela HTML com os dados
      echo "<table>";
      echo "<caption>Livros do autor: $autorPesquisado</caption>";
      echo "<tr>
              <th>ISBN</th>
              <th>Título</th>
              <th>Autor</th>
              <th>Preço</th>
              <th>Data de lançamento</th>
            </tr>";

      // PASSO 5: montar uma linha para cada livro encontrado
      while($livro = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$livro['isbn']}</td>";
        echo "<td>{$livro['titulo']}</td>";
        echo "<td>{$livro['autor']}</td>";
        echo "<td>R$ {$livro['preco']}</td>";
        echo "<td>{$livro['data_lancamento']}</td>";
        echo "</tr>";
      }

      echo "</table>";
    }
  }
}
