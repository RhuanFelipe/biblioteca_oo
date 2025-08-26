<?php

namespace Rhuan\Biblioteca;

abstract class Usuario
{
    // variavel para armazenar os livros emprestados
    protected array $livrosEmprestados = [];

    /**
     * Construtor da classe Usuario
     * @param string $nome  
     * @param string $matricula
     * @param string $email
     */
    public function __construct(
        protected string $nome,
        protected string $matricula,
        protected string $email
    ){}

    // metodo abstrato
    abstract function podePegarEmprestado(): bool;

    /**
     * metodo para Adiciona um livro ao array de livros emprestados
     *@param Livro $livro
     *@return void
     */
    public function adicionarLivrosEmprestados(Livro $livro): void
    {
        if ($this->podePegarEmprestado()) {
            $this->livrosEmprestados[] = $livro;
        } else {
            throw new \Exception("Limite de livros emprestados atingido!");
        }
    }

    /**
     * metodo para remover um livro do array de livros emprestados
     * @param Livro $livro
     * @return void
     */
    public function removerLivroEmprestado(Livro $livro): void
    {
        $this->livrosEmprestados = array_filter(
            $this->livrosEmprestados,
            function ($livroAtual) use ($livro) {
                return $livroAtual !== $livro;
            }
        );
    }

    /**
     * metodo para listar os livros emprestados
     * @return array
     */
    public function listarLivrosEmprestados(): array
    {
        return $this->livrosEmprestados;
    }


    /**
     * Get the value of nome
     */
    public function getNome()
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     *
     * @return  self
     */
    public function setNome($nome)
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of matricula
     */
    public function getMatricula()
    {
        return $this->matricula;
    }

    /**
     * Set the value of matricula
     *
     * @return  self
     */
    public function setMatricula($matricula)
    {
        $this->matricula = $matricula;

        return $this;
    }

    /**
     * Get the value of email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @return  self
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

}
