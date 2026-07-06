<?php
// analisar numero par ou impar
function analisarNumero($numero) {
    if ($numero % 2 == 0) {
        return "O número $numero é par.";
    } else {
        return "O número $numero é ímpar.";
    }
}?>