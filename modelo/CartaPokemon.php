<?php 

class CartaPokemon{
   private string $nome;
   private string $tipo;
   private string $descricao;
   private string $geracao;

   //METÓDOS

   public function __toString()
   {
      $dados = 
      sprintf("
      Nome: %s
      tipo: %s
      Geração: %s\n", $this->nome, $this->tipo, $this->geracao); 

      return $dados;
   }
   public function __construct($n, $t, $d, $g="não definida"){
   
      $this->nome = $n;
      $this->tipo = $t;
      $this->descricao = $d;
      $this->geracao = $g;
   }
   //GETS AND SETS
   

   /**
    * Get the value of nome
    */
   public function getNome()
   {
      return $this->nome;
   }

   /**
    * Set the value of nome
    */
   public function setNome($nome): self
   {
      $this->nome = $nome;

      return $this;
   }

   /**
    * Get the value of tipo
    */
   public function getTipo(): string
   {
      return $this->tipo;
   }

   /**
    * Set the value of tipo
    */
   public function setTipo(string $tipo): self
   {
      $this->tipo = $tipo;

      return $this;
   }

   /**
    * Get the value of descricao
    */
   public function getDescricao(): string
   {
      return $this->descricao;
   }

   /**
    * Set the value of descricao
    */
   public function setDescricao(string $descricao): self
   {
      $this->descricao = $descricao;

      return $this;
   }

   /**
    * Get the value of geracao
    */
   public function getGeracao(): string
   {
      return $this->geracao;
   }

   /**
    * Set the value of geracao
    */
   public function setGeracao(string $geracao): self
   {
      $this->geracao = $geracao;

      return $this;
   }
}
