<?php

namespace Rhuan\Biblioteca;

class Estante{
    // array para armazenar os livros na estante
    private array $livros = [];

    /**
    * Get the value of livros
    */
    public function adicionarLivro(Livro $livro){
        $this->livros[] = $livro;        
    }

    /**
     * metodo para remover um livro da estante
     * @return void
     */
    public function removerLivro(Livro $livro) : void{
        $this->livros = array_filter(
                $this->livros,
                function($livroAtual) use ($livro){
                    return $livroAtual !== $livro;
                }
        );
    }

    /**
     * metodo para verificar se o livro esta na estante
     * @param Livro $livro
     * @return bool
    */
    public function verificarLivro(Livro $livro): bool{
        return in_array($livro, $this->livros, true);
    }
    
    /**
     * metodo para buscar um livro pelo titulo
     * @param string $titulo
     * @return Livro|null
    */
    public function buscarLivroPorTitulo(string $titulo): ?Livro{
        foreach($this->livros as $livro){
            if(str_contains(strtolower($livro->getTitulo()), strtolower($titulo))){
                return $livro;
            }
        }
        return null;
    }

    /**
     * metodo para listar todos os livros na estante
     * @return array
    */
    public function ListarListrosDisponiveis(): array{
        return array_filter($this->livros, function($livroAtual){
            return $livroAtual->estaDisponivel();
        });
    }
}