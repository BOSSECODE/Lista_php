<?php
// cadastro seguro
function mascararCpf($cpf) {
    // Remove caracteres não numéricos
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    // Verifica se o CPF tem 11 dígitos
    if (strlen($cpf) !== 11) {
        return "CPF inválido.";
    }
    
    // Mascarar os primeiros 6 dígitos
    $mascarado = '***.***.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    
    return $mascarado;
}?>