<?php

require __DIR__ . '/vendor/autoload.php';

use Rhuan\Biblioteca\Estante;
use Rhuan\Biblioteca\Livro;
use Rhuan\Biblioteca\Aluno;
use Rhuan\Biblioteca\Professor;
use Rhuan\Biblioteca\Bibliotecario;

$aluno1 = new Aluno("Rhuan Silva", "2024001", "rhuanfelsilva@gmail.com", "Sistemas de Informação");
$aluno2 = new Aluno("Ana Clara", "2024002", "ana.clara@gmail.com", "Engenharia de Software");
$aluno3 = new Aluno("João Pedro", "2024003", "joao.pedro@gmail.com", "Ciência da Computação");
// $professor1 = new Professor("Marco Diaz", "2024201", "teste@gmail.com", "Departamento de Informática");

$livro1 = new Livro("George Orwell", "1984", "1949", "Secker & Warburg", "Distopia", "Inglês");
$livro2 = new Livro("Machado de Assis", "Dom Casmurro", "1899", "Livraria Garnier", "Romance", "Português");
$livro3 = new Livro("J.K. Rowling", "Harry Potter e a Pedra Filosofal", "1997", "Bloomsbury", "Fantasia", "Inglês");
$livro4 = new Livro("Yuval Noah Harari", "Sapiens: Uma Breve História da Humanidade", "2011", "Companhia das Letras", "História", "Português");
$livro1->marcarComoDisponivel();

$estante = new Estante();
$estante->adicionarLivro($livro1);
// $livroEncontrado = $estante->buscarLivroPorTitulo("a");

$bibliotecario = new Bibliotecario();

// Simulando empréstimo e devolução de livros
try { 
    echo "Empréstimo de livro:<br>";
    Bibliotecario::emprestarLivro($aluno1, $livro1, $estante);
    echo "Livro {$livro1->getTitulo()} emprestado para {$aluno1->getNome()}<br>";
    Bibliotecario::devolverLivro($aluno1, $livro1, $estante);
    Bibliotecario::emprestarLivro($aluno2, $livro1, $estante);
} catch (\Exception $e) {
    echo "Erro: " . $e->getMessage();
}
