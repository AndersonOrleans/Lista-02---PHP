<?php

class BancoDeDados {

  // atributos da classe
  public $nomeDoBanco;
  public $nomeDaTabela;
  public $servidor;
  public $usuario;
  public $senha;

  // FUNÇÃO 1: construtor - guarda as configurações do banco
  function __construct(
    $servidorBanco,
    $usuarioBanco,
    $senhaBanco,
    $nomeBanco,
    $nomeTabela
  ) {
    $this->servidor     = $servidorBanco;
    $this->usuario      = $usuarioBanco;
    $this->senha        = $senhaBanco;
    $this->nomeDoBanco  = $nomeBanco;
    $this->nomeDaTabela = $nomeTabela;
  }

  // FUNÇÃO 2: abre a conexão com o MySQL
  function criarConexao() {
    $conexao = new mysqli(
      $this->servidor,
      $this->usuario,
      $this->senha
    ) or die("Erro na conexão");

    // retorna a conexão para ser usada nas outras funções
    return $conexao;
  }

  // FUNÇÃO 3: cria o banco de dados se não existir
  function criarBanco($conexao) {
    $sql = "CREATE DATABASE IF NOT EXISTS $this->nomeDoBanco";
    $conexao->query($sql) or die($conexao->error);
  }

  // FUNÇÃO 4: seleciona o banco para usar
  function abrirBanco($conexao) {
    $conexao->select_db($this->nomeDoBanco);
  }

  // FUNÇÃO 5: define o charset para suportar acentos
  function definirCharset($conexao) {
    $conexao->set_charset("utf8");
  }

  // FUNÇÃO 6: cria a tabela de projetos se não existir
  function criarTabela($conexao) {
    $sql = "CREATE TABLE IF NOT EXISTS $this->nomeDaTabela (

              -- id_projeto é inteiro, não pode ser nulo e incrementa sozinho
              id_projeto INT NOT NULL AUTO_INCREMENT,

              -- orcamento aceita até 10 dígitos com 2 casas decimais, não pode ser nulo
              orcamento DECIMAL(10,2) NOT NULL,

              -- data_inicio armazena datas no formato AAAA-MM-DD, não pode ser nulo
              data_inicio DATE NOT NULL,

              -- horas é inteiro e não pode ser nulo
              horas INT NOT NULL,

              -- id_projeto é a chave primária da tabela
              PRIMARY KEY(id_projeto)

            ) ENGINE=InnoDB;";

    $conexao->query($sql) or die($conexao->error);
  }

  // FUNÇÃO 7: fecha a conexão com o banco
  function desconectar($conexao) {
    $conexao->close();
  }
}

?>