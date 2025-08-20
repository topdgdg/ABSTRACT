<?php

interface ProdutoBase {
    public function calcularPrecoFinal();
    public function getNome();
}

abstract class Produto implements ProdutoBase {

    private $nome;
    private $precoBase;

    public function __construct($nome, $precoBase) {
        $this->setNome($nome);
        $this->setprecoBase($precoBase);
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getprecoBase() {
        return $this->precoBase;
    }

    public function setprecoBase($precoBase) {
        if ($precoBase >= 0) {
            $this->precoBase = $precoBase;
        } else {
            echo "Erro: preço base não pode ser negativo.\n";
        }
    }

}

class Livro extends Produto {
    public function calcularPrecoFinal() {
        return $this->getprecoBase() * .10;
    }
    public function mostrarBonus() {
        $bonus = $this->calcularPrecoFinal();
       $scb = $this->getprecoBase() + $bonus;
        echo $this->getNome() . ", o livro com a taxa de envio fica: R$ " . number_format($scb, 2, ',', '.') . "\n";

    }
}


class Eletronico extends Produto {
    public function calcularPrecoFinal() {
        return $this->getprecoBase() * 0.15;
    }
    public function mostrarBonus() {
    $bonus = $this->calcularPrecoFinal();
       $scb = $this->getprecoBase() + $bonus;
        echo $this->getNome() . ", o valor do eletronico com imposto fica: R$ " . number_format($scb, 2, ',', '.') . "\n";

    }
}

class Roupa extends Produto {
    public function calcularPrecoFinal() {
        return $this->getprecoBase() * 5 /100;
    }
    public function mostrarBonus() {
     $bonus = $this->calcularPrecoFinal();
       $scb = $this->getprecoBase() + $bonus;
        echo $this->getNome() . ", o desconta da roupa fica: R$ " . number_format($scb, 2, ',', '.') . "\n";

    }
}

$livro = new livro("Cujo", 85);
$livro->mostrarBonus();

$eletro = new Eletronico("Galaxy z flip", 3300);
$eletro->mostrarBonus();

$roupa = new Roupa("Camiseta", 250);
$roupa->mostrarBonus();