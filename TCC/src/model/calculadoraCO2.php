<?php

include_once(__DIR__."src/model/Consumo.php");
include_once(__DIR__."src/model/Resultado.php");


class CalculadoraCO2 {
       private const FATORES = [
     
        'gasolina' => 2.3, 
        'etanol' => 0.5,   
       
        'eletricidade' => 0.1, 
        'botijao_gas' => 35.0,  
    ];

       private const CO2_POR_ARVORE_ANO = 20.0;

    private array $consumos = [];

    public function adicionarConsumo(Consumo $consumo): void {
        if ($consumo->valor > 0) {
            $this->consumos[] = $consumo;
        }
    }

    public function calcularEmissaoTotal(): ResultadoCO2 {
        $emissao_mensal = 0.0;

        foreach ($this->consumos as $consumo) {
            $fator = self::FATORES[$consumo->tipo] ?? 0;

        
            $emissao_consumo = $consumo->valor * $fator;
            $emissao_mensal += $emissao_consumo;
        }

        
        $emissao_anual = $emissao_mensal * 12;
        $arvores = ceil($emissao_anual / self::CO2_POR_ARVORE_ANO);
        
        
        return new ResultadoCO2($emissao_mensal, $emissao_anual, (int)$arvores);
    }
}