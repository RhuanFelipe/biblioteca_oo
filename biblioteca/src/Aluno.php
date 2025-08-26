<?php

namespace Rhuan\Biblioteca;

class Aluno extends Usuario
{
    // constante para o maximo de livros que um aluno pode pegar emprestado
    private const MAXIMO_LIVROS_EMPRESTADOS = 1;

    /**
     * Construtor da classe Aluno
     * @param string $nome  
     * @param string $matricula
     *  @param string $email
     * @param string $curso
     */
    public function __construct(
        string $nome,
        string $matricula,
        string $email,
        protected string $curso // novo atributo
    ){
        parent::__construct($nome, $matricula, $email); // chama o construtor da classe pai
    }

    // implementa o metodo abstrato podePegarEmprestado da classe pai
    public function podePegarEmprestado(): bool
    {
        return count($this->livrosEmprestados) < self::MAXIMO_LIVROS_EMPRESTADOS;
    }

    /**
     * Get the value of curso
     */
    public function getCurso()
    {
        return $this->curso;
    }

    /**
     * Set the value of curso
     *
     * @return  self
     */
    public function setCurso($curso)
    {
        $this->curso = $curso;

        return $this;
    }
}
