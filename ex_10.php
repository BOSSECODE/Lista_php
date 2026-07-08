<?php
function calcularMedia($notas)
{
    $media = array_sum($notas) / count($notas);

    if ($media >= 7) {
        $situacao = "Aprovado";
    } elseif ($media >= 5) {
        $situacao = "Recuperação";
    } else {
        $situacao = "Reprovado";
    }

    return [
        "Maior Nota" => max($notas),
        "Menor Nota" => min($notas),
        "Média" => $media,
        "Situação" => $situacao
    ];
}

print_r(calcularMedia([8, 7, 9, 6]));
?>