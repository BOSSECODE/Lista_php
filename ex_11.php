<?php
function formatarTexto($texto)
{
    return [
        "Maiúsculas" => strtoupper($texto),
        "Minúsculas" => strtolower($texto),
        "Primeira Letra Maiúscula" => ucwords(strtolower($texto)),
        "Quantidade de Caracteres" => strlen($texto)
    ];
}

print_r(formatarTexto("Programação em PHP"));
?>