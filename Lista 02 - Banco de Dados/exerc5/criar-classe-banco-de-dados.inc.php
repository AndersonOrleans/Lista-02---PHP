<?php

 class BancoDeDados {

  // atributos da classe
  public $nomeDoBanco;
  public $nomeDaTabela;
  public $servidor;
  public $usuario;
  public $senha;

  // FUNÇÃO 1: construtor - guarda as configurações do banco
  function __construct($servidorBanco, $usuarioBanco, $senhaBanco, $nomeBanco, $nomeTabela) {
   $this->servidor     = $servidorBanco;
   $this->usuario      = $usuarioBanco;
   $this->senha        = $senhaBanco;
   $this->nomeDoBanco  = $nomeBanco;
   $this->nomeDaTabela = $nomeTabela;
   }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 2: abre a conexão com o MySQL
  function criarConexao() {
   $conexao = new mysqli($this->servidor, $this->usuario, $this->senha) OR die($conexao->error);

   // retorna a conexão para ser usada nas outras funções
   return $conexao;
   }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 3: cria o banco de dados se não existir
  function criarBanco($conexao) {
   $sql = "CREATE DATABASE IF NOT EXISTS $this->nomeDoBanco";
   $conexao->query($sql) or die($conexao->error);
   }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 4: seleciona o banco para usar
  function abrirBanco($conexao) {
   $conexao->select_db($this->nomeDoBanco);
   }

// ---------------------------------------------------------------------------------------------------------------------------//   

  // FUNÇÃO 5: define o charset para suportar acentos
  function definirCharset($conexao) {
   $conexao->set_charset("utf8");
   }

// ---------------------------------------------------------------------------------------------------------------------------//

  // FUNÇÃO 6: cria a tabela de livros se não existir
  function criarTabela($conexao) {
   $sql = "CREATE TABLE IF NOT EXISTS $this->nomeDaTabela (

            -- isbn é o identificador único do livro, máximo 20 caracteres
            isbn VARCHAR(20) PRIMARY KEY,

            -- titulo não pode ser nulo, máximo 150 caracteres
            titulo VARCHAR(150) NOT NULL,

            -- autor não pode ser nulo, máximo 100 caracteres
            autor VARCHAR(100) NOT NULL,

            -- preco aceita até 10 dígitos com 2 casas decimais, não pode ser nulo
            preco DECIMAL(10,2) NOT NULL,

            -- data_lancamento armazena datas no formato AAAA-MM-DD, não pode ser nulo
            data_lancamento DATE NOT NULL

           ) ENGINE=innoDB;";

   $conexao->query($sql) OR die($conexao->error);
   }

// ---------------------------------------------------------------------------------------------------------------------------//
   
  // FUNÇÃO 7: fecha a conexão com o banco
  function desconectar($conexao) {
   $conexao->close();
   }

 }