<?php
function converterTemperatura($valor, $origem, $destino)
{
    if ($origem == "C") {
        if ($destino == "F") return ($valor * 9/5) + 32;
        if ($destino == "K") return $valor + 273.15;
    }

    if ($origem == "F") {
        if ($destino == "C") return ($valor - 32) * 5/9;
        if ($destino == "K") return (($valor - 32) * 5/9) + 273.15;
    }

    if ($origem == "K") {
        if ($destino == "C") return $valor - 273.15;
        if ($destino == "F") return (($valor - 273.15) * 9/5) + 32;
    }

    return $valor;
}

echo converterTemperatura(30, "C", "F");
?>