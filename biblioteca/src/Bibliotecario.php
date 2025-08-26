<?php

namespace Rhuan\Biblioteca;

class Bibliotecario
{
    /**
    * metodo para emprestar um livro
    * @param Usuario $usuario
    * @param Livro $livro
    * @param Estante $estante
    * @return bool
    */
    public static function emprestarLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        // Verifica se o livro esta disponivel 
        // Verifica se o usuario pode pegar emprestado
        if(!$livro->estaDisponivel()){
            throw new \Exception("Livro não está disponível.");
            return false;
        }
        if(!$usuario->podePegarEmprestado()){
            throw new \Exception("Usuário não pode pegar mais livros emprestados.");
            return false;
        }
        if(!$estante->buscarLivroPorTitulo($livro->getTitulo())){
            throw new \Exception("Livro não está na estante.");
            return false;
        }

        $livro->marcarComoEmprestado();
        $usuario->adicionarLivrosEmprestados($livro);
        $estante->removerLivro($livro);

        return true;
    }

    /**
    * metodo para devolver um livro
    * @param Usuario $usuario
    * @param Livro $livro
    * @param Estante $estante
    * @return bool
    */
    public static function devolverLivro(Usuario $usuario, Livro $livro, Estante $estante): bool
    {
        // pegar livro do usuario e botar na estante
        if($livro->estaDisponivel()){
            throw new \Exception("Livro já está na estante.");
            return false;
        }
        if($estante->verificarLivro($livro)){
            throw new \Exception("Livro já está na estante.");
            return false;
        }
        if(!in_array($livro, $usuario->listarLivrosEmprestados(), true)){
            throw new \Exception("Usuário não possui esse livro.");
            return false;
        }

        $usuario->removerLivroEmprestado($livro);
        $estante->adicionarLivro($livro);
        $livro->marcarComoDisponivel();

        return true;
    }
}