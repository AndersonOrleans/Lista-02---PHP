<?php

class Projetos {

  // atributos da classe
  public $idProjeto;
  public $orcamento;
  public $dataInicio;
  public $horas;

  // FUNÇÃO 1: recebe os dados do formulário e limpa os valores
  function receberDadosForm($conexao) {
    $this->idProjeto  = trim($conexao->escape_string($_POST["id_projeto"]));
    $this->orcamento  = trim($conexao->escape_string($_POST["orcamento"]));
    $this->dataInicio = trim($conexao->escape_string($_POST["data_inicio"]));
    $this->horas      = trim($conexao->escape_string($_POST["horas"]));
  }

  // FUNÇÃO 2: verifica se o ID já existe e cadastra o projeto no banco
  function cadastrar($conexao, $nomeDaTabela) {

    // PASSO 1: verificar se o ID do projeto já existe no banco
    $sqlVerifica = "SELECT id_projeto FROM $nomeDaTabela WHERE id_projeto = '$this->idProjeto'";

    $resultado = $conexao->query($sqlVerifica) or die($conexao->error);

    // PASSO 2: se já existe, avisa o usuário
    if($resultado->num_rows > 0) {
      echo "<p class='erro'> Caro usuário(a), já existe um projeto com este número. </p>";

    } else {

      // PASSO 3: se não existe, cadastra o projeto no banco
      $sql = "INSERT INTO $nomeDaTabela (id_projeto, orcamento, data_inicio, horas) VALUES (
                '$this->idProjeto',
                $this->orcamento,
                '$this->dataInicio',
                $this->horas
              )";

      $conexao->query($sql) or die($conexao->error);

      echo "<p class='sucesso'> Projeto cadastrado com sucesso na base de dados. </p>";
    }
  }

  // FUNÇÃO 3: lista o ID e orçamento de todos os projetos ordenados pelo ID
  function listarProjetos($conexao, $nomeDaTabela) {

    // PASSO 1: buscar apenas id_projeto e orcamento ordenados pelo ID
    $sql = "SELECT id_projeto, orcamento FROM $nomeDaTabela ORDER BY id_projeto";
    $resultado = $conexao->query($sql) or die($conexao->error);

    // PASSO 2: verificar se existe algum projeto cadastrado
    if($resultado->num_rows == 0) {
      echo "<p class='erro'> Não há projetos cadastrados. </p>";

    } else {

      // PASSO 3: montar a tabela HTML com os dados
      echo "<table>";
      echo "<caption>Projetos cadastrados</caption>";
      echo "<tr>
              <th>ID do projeto</th>
              <th>Orçamento</th>
            </tr>";

      // PASSO 4: montar uma linha para cada projeto
      while($projeto = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$projeto['id_projeto']}</td>";
        echo "<td>R$ {$projeto['orcamento']}</td>";
        echo "</tr>";
      }

      echo "</table>";
    }
  }

  // FUNÇÃO 4: conta os projetos com data de início posterior a 01/01/2020
  function contarProjetosPosteriores($conexao, $nomeDaTabela) {

    // PASSO 1: contar projetos com data posterior a 2020-01-01
    // o MySQL usa o formato AAAA-MM-DD para datas
    $sql = "SELECT COUNT(*) AS total
            FROM $nomeDaTabela
            WHERE data_inicio > '2020-01-01'";

    $resultado = $conexao->query($sql) or die($conexao->error);

    // PASSO 2: pegar o resultado da contagem
    $linha = $resultado->fetch_assoc();

    // PASSO 3: verificar se há projetos posteriores a 01/01/2020
    if($linha["total"] == 0) {
      echo "<p class='erro'> Nenhum projeto possui data de início posterior a 01/01/2020. </p>";
    } else {
      echo "<p class='sucesso'> Existem <span>{$linha['total']}</span> projeto(s) com data de início posterior a 01/01/2020. </p>";
    }
  }

  // FUNÇÃO 5: exclui projetos com menos de 100 horas e orçamento inferior a R$1000
  function excluirProjetos($conexao, $nomeDaTabela) {

    // PASSO 1: excluir projetos que atendam às duas condições ao mesmo tempo
    // AND significa que as DUAS condições precisam ser verdadeiras
    $sql = "DELETE FROM $nomeDaTabela
            WHERE horas < 100
            AND orcamento < 1000";

    $conexao->query($sql) or die($conexao->error);

    // PASSO 2: verificar quantos registros foram excluídos
    // affected_rows retorna o número de linhas afetadas pelo DELETE
    $registrosExcluidos = $conexao->affected_rows;

    // PASSO 3: mostrar o resultado da exclusão
    if($registrosExcluidos == 0) {
      echo "<p class='erro'> Nenhum projeto com menos de 100 horas e orçamento inferior a R$1000,00 foi encontrado. </p>";
    } else {
      echo "<p class='sucesso'> Foram excluídos <span>$registrosExcluidos</span> projeto(s). </p>";
    }
  }
}

?>