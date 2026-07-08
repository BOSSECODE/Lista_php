<?php
function analisarNumero($numero)
{
    $par = ($numero % 2 == 0) ? "Par" : "Ímpar";

    $primo = "Primo";
    if ($numero < 2) {
        $primo = "Não é primo";
    } else {
        for ($i = 2; $i <= sqrt($numero); $i++) {
            if ($numero % $i == 0) {
                $primo = "Não é primo";
                break;
            }
        }
    }

    $soma = 0;
    for ($i = 1; $i < $numero; $i++) {
        if ($numero % $i == 0) {
            $soma += $i;
        }
    }

    $perfeito = ($soma == $numero) ? "Perfeito" : "Não é perfeito";

    return [
        "Paridade" => $par,
        "Primo" => $primo,
        "Perfeito" => $perfeito
    ];
}

print_r(analisarNumero(28));
?>