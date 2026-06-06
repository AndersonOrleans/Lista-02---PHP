<?php

 class Alunos {

  // atributos da classe
  public $matricula;
  public $nome;
  public $mediaFinal;

  // FUNÇÃO 1: recebe os dados do formulário e limpa os valores
  function receberDadosForm($conexao) {
   $this->matricula  = trim($conexao->escape_string($_POST["matric"]));
   $this->nome       = trim($conexao->escape_string($_POST["aluno"]));
   $this->mediaFinal = trim($conexao->escape_string($_POST["media"]));
   }

  // FUNÇÃO 2: verifica se a matrícula já existe no banco
  function matriculaExiste($conexao, $nomeDaTabela) {
   $sql = "SELECT COUNT(*) FROM $nomeDaTabela WHERE matricula = '$this->matricula'";
   $resultado = $conexao->query($sql) or die($conexao->error);

   $vetorRegistro = $resultado->fetch_array();

   // retorna true se a matrícula já existe, false se não existe
   return $vetorRegistro[0] > 0;
   }

  // FUNÇÃO 3: cadastra o aluno no banco de dados
  function cadastrar($conexao, $nomeDaTabela) {
   $sql = "INSERT INTO $nomeDaTabela VALUES(
            '$this->matricula',
            '$this->nome',
            $this->mediaFinal)";
   $conexao->query($sql) or die($conexao->error);
   }

  // FUNÇÃO 4: mostra todos os alunos em formato de tabela
  function tabularDados($conexao, $nomeDaTabela) {
   echo "<table>
          <caption> Dados dos alunos cadastrados no banco de dados </caption>
          <tr>
           <th> Matrícula </th>
           <th> Aluno </th>
           <th> Média de PRWII </th>
          </tr>";

   // busca todos os alunos no banco
   $sql = "SELECT * FROM $nomeDaTabela";
   $resultado = $conexao->query($sql) or die($conexao->error);

   // monta uma linha da tabela para cada aluno
   while($vetorRegistro = $resultado->fetch_array()) {
    $matric = htmlentities($vetorRegistro[0], ENT_QUOTES, "UTF-8");
    $aluno  = htmlentities($vetorRegistro[1], ENT_QUOTES, "UTF-8");
    $media  = htmlentities($vetorRegistro[2], ENT_QUOTES, "UTF-8");

    echo "<tr>
           <td> $matric </td>
           <td> $aluno </td>
           <td> $media </td>
          </tr>";
    }

   echo "</table>";
   }

  // FUNÇÃO 5: conta e mostra o número de alunos aprovados
  function contarAprovados($conexao, $nomeDaTabela) {

   // conta apenas alunos com média maior ou igual a 6
   $sql = "SELECT COUNT(*) FROM $nomeDaTabela WHERE media >= 6";
   $resultado = $conexao->query($sql) or die($conexao->error);

   $vetorRegistro = $resultado->fetch_array();
   $numeroAlunosAprovados = htmlentities($vetorRegistro[0], ENT_QUOTES, "UTF-8");

   echo "<p> Número de alunos aprovados em PRWII e registrados no banco de dados = <span> $numeroAlunosAprovados </span> aluno(s) </p>";
   }

 }