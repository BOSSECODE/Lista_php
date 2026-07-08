<?php
function estatisticasNumericas($numeros)
{
    sort($numeros);

    $soma = array_sum($numeros);
    $media = $soma / count($numeros);

    $pares = 0;
    $impares = 0;

    foreach ($numeros as $n) {
        if ($n % 2 == 0)
            $pares++;
        else
            $impares++;
    }

    $mediana = $numeros[floor(count($numeros)/2)];

    return [
        "Soma"=>$soma,
        "Média"=>$media,
        "Maior"=>max($numeros),
        "Menor"=>min($numeros),
        "Mediana"=>$mediana,
        "Pares"=>$pares,
        "Ímpares"=>$impares
    ];
}

print_r(estatisticasNumericas([5,7,9,2,8,4,1]));
?>