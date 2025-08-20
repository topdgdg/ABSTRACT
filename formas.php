<?php

abstract class Forma {
    private $nome;
    private $largura;
    private $altura;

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

      public function getLargura() {
        return $this->largura;
    }

    public function setLargura($largura) {
        if ($largura >= 0) {
            $this->largura = $largura;
        } else {
            echo "Erro: a largura não pode ser negativa.\n";
        }
    }

      public function getAltura() {
        return $this->altura;
    }

    public function setAltura($altura) {
        if ($altura >= 0) {
            $this->altura = $altura;
        } else {
            echo "Erro: a altura não pode ser negativa.\n";
        }    }

    abstract public function calcularArea();
    abstract public function calcularPerimetro();

}

class Retangulo extends Forma {
    public function calcularArea() {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro() {
        return 2 * ($this->largura + $this->altura)
    }

    public function exibirResultados() {
        echo "A area do retangulo é " . $this->calcularArea() . "a area do perimetro é " . $this->calcularPerimetro();
    }
}

class Circulo extends Forma {
    public function calcularArea() {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro() {
        return 2 * ($this->largura + $this->altura)
    }

    public function exibirResultados() {
        echo "A area do retangulo é " . $this->calcularArea() . "a area do perimetro é " . $this->calcularPerimetro();
    }
}

