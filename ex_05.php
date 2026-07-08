<?php
function analisarTexto($texto)
{
    $palavras = str_word_count($texto);
    $caracteres = strlen($texto);

    preg_match_all('/[aeiouáàãâéêíóôõú]/iu', $texto, $vogais);
    $qtdVogais = count($vogais[0]);

    preg_match_all('/[bcdfghjklmnpqrstvwxyz]/iu', $texto, $consoantes);
    $qtdConsoantes = count($consoantes[0]);

    return [
        "Palavras" => $palavras,
        "Caracteres" => $caracteres,
        "Vogais" => $qtdVogais,
        "Consoantes" => $qtdConsoantes
    ];
}

print_r(analisarTexto("Programação em PHP"));
?>