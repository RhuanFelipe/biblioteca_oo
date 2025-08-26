<?php

class Carro{
    // atributos
    // public int $ano;
    // public string $cor;
    // public string $modelo;
   
    //metodos especiais
    public function __construct(public string $cor,public int $ano,public string $modelo){}
    // public function __construct(string $cor, int $ano, string $modelo)
    // {
    //     $this->cor = $cor;
    //     $this->ano = $ano;
    //     $this->modelo = $modelo;
    // }
    // metodos
    public function acelerar(){
        echo "carro acelerado...";
    }

    public function freiar(){
        echo "carro freiando...";
    }
}
$carro = new Carro("Prata", 2012, "Celta 1.0 lt");
$carro2 = new Carro("Branco", 2009, "Prisma 1.4 lt");
// $carro = new Carro();
// $carro->ano = 2012;
// $carro->modelo = "Celta 1.0 lt";
// $carro->cor = "Prata";

// $carro2 = new Carro();
// $carro2->ano = 2009;
// $carro2->modelo = "Prisma 1.4 lt";
// $carro2->cor = "Branco";

var_dump($carro);
var_dump($carro2);