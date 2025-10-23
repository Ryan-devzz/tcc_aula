<?php

// Processa o formulário e exibe a view

require_once __DIR__ . '/src/models/ResultadoCO2.php';

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ler e sanitizar entradas
    $gasolina_litros   = isset($_POST['gasolina_litros']) ? floatval($_POST['gasolina_litros']) : 0.0;
    $etanol_litros     = isset($_POST['etanol_litros']) ? floatval($_POST['etanol_litros']) : 0.0;
    $eletricidade_kwh  = isset($_POST['eletricidade_kwh']) ? floatval($_POST['eletricidade_kwh']) : 0.0;
    $botijao_qtd       = isset($_POST['botijao_qtd']) ? floatval($_POST['botijao_qtd']) : 0.0;

    // Fatores simplificados (valores aproximados)
    $F_GASOLINA   = 2.31;   // kg CO2 por litro de gasolina
    $F_ETANOL     = 1.50;   // kg CO2 por litro de etanol (simplificado)
    $F_ELETRIC    = 0.095;  // kg CO2 por kWh (média simplificada)
    $F_BOTIJAO    = 24.0;   // kg CO2 por botijão 13kg (valor simplificado)
    $TREE_ABS_YEAR = 21.0;  // kg CO2 absorvidos por árvore por ano (valor simplificado)

    // Cálculo
    $emissao_gasolina = $gasolina_litros * $F_GASOLINA;
    $emissao_etanol   = $etanol_litros * $F_ETANOL;
    $emissao_eletric  = $eletricidade_kwh * $F_ELETRIC;
    $emissao_botijao  = $botijao_qtd * $F_BOTIJAO;

    $emissao_mensal_kg = max(0.0, $emissao_gasolina + $emissao_etanol + $emissao_eletric + $emissao_botijao);
    $emissao_anual_kg  = $emissao_mensal_kg * 12.0;

    $arvores_compensacao = 0;
    if ($TREE_ABS_YEAR > 0) {
        $arvores_compensacao = (int) ceil($emissao_anual_kg / $TREE_ABS_YEAR);
    }

    $resultado = new ResultadoCO2($emissao_mensal_kg, $emissao_anual_kg, $arvores_compensacao);
}

// Renderizar a view (a view espera $resultado quando houver)
include __DIR__ . '/src/views/Formulario.phtml';