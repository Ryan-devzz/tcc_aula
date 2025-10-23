<?php

class Consumo {
    public string $tipo;
    public float $valor;
    public string $unidade;

    public function __construct(string $tipo, float $valor, string $unidade) {
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->unidade = $unidade;
    }
}