<?php

class ResultadoCO2 {
    public float $emissao_mensal_kg;
    public float $emissao_anual_kg;
    public int $arvores_compensacao;

    public function __construct(float $mensal, float $anual, int $arvores) {
        $this->emissao_mensal_kg = $mensal;
        $this->emissao_anual_kg = $anual;
        $this->arvores_compensacao = $arvores;
    }
}