<?php
// converter temperatura 
function converterTemperatura($temperatura, $unidadeOrigem, $unidadeDestino) {
    if ($unidadeOrigem === 'C' && $unidadeDestino === 'F') {
        return ($temperatura * 9/5) + 32;
    } elseif ($unidadeOrigem === 'F' && $unidadeDestino === 'C') {
        return ($temperatura - 32) * 5/9;
    } else {
        return "Unidades de temperatura inválidas.";
    }
}?>