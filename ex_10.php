<?php
// calcular media
function calcularMedia($notas) {
    $soma = array_sum($notas);
    $quantidade = count($notas);
    return $quantidade > 0 ? $soma / $quantidade : 0;
}
?>