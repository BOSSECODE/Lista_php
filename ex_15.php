<?php

function calcularIMC($peso,$altura){
    return $peso/($altura*$altura);
}

function validarEmail($email){
    return filter_var($email,FILTER_VALIDATE_EMAIL);
}

function gerarSenha($tam){
    return substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890"),0,$tam);
}

function contarVogais($texto){
    preg_match_all('/[aeiouáàâãéêíóôõú]/iu',$texto,$v);
    return count($v[0]);
}

function inverterTexto($texto){
    return strrev($texto);
}

function calcularIdade($ano){
    return date("Y")-$ano;
}

function converterMoeda($valor,$cotacao){
    return $valor*$cotacao;
}

function formatarTelefone($telefone){
    return preg_replace("/(\d{2})(\d{5})(\d{4})/","($1) $2-$3",$telefone);
}

function saudacao(){
    $hora=date("H");

    if($hora<12)
        return "Bom dia";
    elseif($hora<18)
        return "Boa tarde";
    else
        return "Boa noite";
}

function senhaForte($senha){
    return preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8,}$/',$senha);
}

?>