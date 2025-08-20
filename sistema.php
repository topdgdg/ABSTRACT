<?php

abstract class Funcionarios {

    private $nome;
    private $salario;

    public function __construct($nome, $salario) {
        $this->setNome($nome);
        $this->setSalario($salario);
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getSalario() {
        return $this->salario;
    }

    public function setSalario($salario) {
        if ($salario >= 0) {
            $this->salario = $salario;
        } else {
            echo "Erro: salário não pode ser negativo.\n";
        }
    }

    abstract public function calcularBonus();
}
class Gerente extends Funcionarios {
    public function calcularBonus() {
        return $this->getSalario() * 0.20;
    }

    public function mostrarBonus() {
        $bonus = $this->calcularBonus();
        $scb = $this->getSalario() + $bonus;

        echo $this->getNome() . ", seu salário com bônus é: R$ " . number_format($scb, 2, ',', '.') . "\n";
    }
}


class Desenvolvidor extends Funcionarios {
    public function calcularBonus() {
        return $this->getSalario() * 0.10;
    }

    public function mostrarBonus() {
       $bonus = $this->calcularBonus();
       $scb = $this->getSalario() + $bonus;

        echo $this->getNome() . ", seu salário com bônus é: R$ " . number_format($scb, 2, ',', '.') . "\n";

    }
}

$ger = new Gerente("João", 7000);
$ger->mostrarBonus($ger);

$dev = new Desenvolvidor("Jorge", 3000);
$dev->mostrarBonus($dev);