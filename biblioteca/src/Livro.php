<?php

namespace Rhuan\Biblioteca;

class Livro
{
    // variavel para saber se o livro esta disponivel
    private bool $disponivel = false;

    /**
     * Construtor da classe Livro
     * @param string $autor
     * @param string $titulo
     * @param string $anoPublicacao
     * @param string $editora
     * @param string $genero
     * @param string $idioma
     */
    public function __construct(
        private string $autor,
        private string $titulo,
        private string $anoPublicacao,
        private string $editora,
        private string $genero,
        private string $idioma
    ){}

    /**
     * metodo para marcar o livro como emprestado
     * @return void
     */
    public function marcarComoEmprestado()
    {
        $this->disponivel = false;
    }

    /** 
     * metodo para marcar o livro como disponivel
     * @return void
     */
    public function marcarComoDisponivel()
    {
        $this->disponivel = true;
    }

    /**
     * metodo para verificar se o livro esta disponivel
     * @return bool
     */
    public function estaDisponivel(): bool
    {
        return $this->disponivel;
    }


    /**
     * Get the value of autor
     */
    public function getAutor()
    {
        return $this->autor;
    }

    /**
     * Set the value of autor
     *
     * @return  self
     */
    public function setAutor($autor)
    {
        $this->autor = $autor;

        return $this;
    }

    /**
     * Get the value of titulo
     */
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     *
     * @return  self
     */
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of anoPublicacao
     */
    public function getAnoPublicacao()
    {
        return $this->anoPublicacao;
    }

    /**
     * Set the value of anoPublicacao
     *
     * @return  self
     */
    public function setAnoPublicacao($anoPublicacao)
    {
        $this->anoPublicacao = $anoPublicacao;

        return $this;
    }

    /**
     * Get the value of editora
     */
    public function getEditora()
    {
        return $this->editora;
    }

    /**
     * Set the value of editora
     *
     * @return  self
     */
    public function setEditora($editora)
    {
        $this->editora = $editora;

        return $this;
    }

    /**
     * Get the value of genero
     */
    public function getGenero()
    {
        return $this->genero;
    }

    /**
     * Set the value of genero
     *
     * @return  self
     */
    public function setGenero($genero)
    {
        $this->genero = $genero;

        return $this;
    }

    /**
     * Get the value of idioma
     */
    public function getIdioma()
    {
        return $this->idioma;
    }

    /**
     * Set the value of idioma
     *
     * @return  self
     */
    public function setIdioma($idioma)
    {
        $this->idioma = $idioma;

        return $this;
    }
}
