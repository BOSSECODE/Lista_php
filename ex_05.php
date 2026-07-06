<?php
// analisar texto 
function analisarTexto($texto) {
    $palavras = str_word_count($texto);
    $caracteres = strlen($texto);
    $frases = substr_count($texto, '.') + substr_count($texto, '!') + substr_count($texto, '?');
    
    return [
        'palavras' => $palavras,
        'caracteres' => $caracteres,
        'frases' => $frases
    ];
}?>