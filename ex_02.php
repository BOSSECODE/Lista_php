<?php
function inverterTexto($texto)
{
    echo "Texto invertido: " . strrev($texto) . "<br>";
    echo "Quantidade de caracteres: " . strlen($texto);
}

inverterTexto("Programação em PHP");
?>