<?php
function calcularDesconto($valor)
{
    $desconto = 0;

    if ($valor > 1000) {
        $desconto = 0.30;
    } elseif ($valor > 500) {
        $desconto = 0.20;
    } elseif ($valor > 100) {
        $desconto = 0.10;
    }

    return [
        "Valor Original" => $valor,
        "Desconto" => $valor * $desconto,
        "Valor Final" => $valor - ($valor * $desconto)
    ];
}

print_r(calcularDesconto(800));
?>