<?php
function criptografarMensagem($texto, $chave = 3)
{
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $resultado .= chr(ord($texto[$i]) + $chave);
    }

    return $resultado;
}

function descriptografarMensagem($texto, $chave = 3)
{
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $resultado .= chr(ord($texto[$i]) - $chave);
    }

    return $resultado;
}

$mensagem = "PHP";
$criptografada = criptografarMensagem($mensagem);

echo "Original: $mensagem <br>";
echo "Criptografada: $criptografada <br>";
echo "Descriptografada: ".descriptografarMensagem($criptografada);
?>