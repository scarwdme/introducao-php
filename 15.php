<?php
class Carro {
    public $marca;
    public $modelo;
    public $ano;

    // Construtor
    public function __construct($marca, $modelo, $ano) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }

    public function exibirInfo() {
        return "Carro: $this->marca $this->modelo ($this->ano)";
    }
}

// Criando objeto já com valores
$carro1 = new Carro("Honda", "Civic", 2023);

echo $carro1->exibirInfo() . "<br>";
?>