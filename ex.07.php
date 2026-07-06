<?php
// calcular desconto
function calcularDesconto($precoOriginal, $percentualDesconto) {
    if ($percentualDesconto < 0 || $percentualDesconto > 100) {
        return "Percentual de desconto inválido.";
    }
    
    $desconto = ($precoOriginal * $percentualDesconto) / 100;
    $precoFinal = $precoOriginal - $desconto;
    
    return $precoFinal;
}?>