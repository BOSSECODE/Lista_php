<?php
// formatar texto 
function formatarTexto($texto)
{
    echo "Texto formatado: " . ucwords(strtolower($texto)) . "<br>";
    echo "Quantidade de caracteres: " . strlen($texto);
}