<?php

namespace Rhuan\Biblioteca;

class Professor extends Usuario
{
    // constante para o maximo de livros que um professor pode pegar emprestado
    private const MAXIMO_LIVROS_EMPRESTADOS = 3;

    /**
     * Construtor da classe Aluno
     * @param string $nome  
     * @param string $matricula
     * @param string $email
     * @param string $departamento
     */
    public function __construct(
        string $nome,
        string $matricula,
        string $email,
        protected string $departamento // novo atributo
    ){
        parent::__construct($nome, $matricula, $email); // chama o construtor da classe pai
    }

    // implementa o metodo abstrato podePegarEmprestado da classe pai
    public function podePegarEmprestado(): bool
    {
        return count($this->livrosEmprestados) < self::MAXIMO_LIVROS_EMPRESTADOS;
    }

    /**
     * Get the value of departamento
     */
    public function getDepartamento()
    {
        return $this->departamento;
    }

    /**
     * Set the value of departamento
     *
     * @return  self
     */
    public function setDepartamento($departamento)
    {
        $this->departamento = $departamento;

        return $this;
    }
}
