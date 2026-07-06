<?php
// cadastro seguro
function mascararCpf($cpf) {
    // Remove caracteres não numéricos
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    // Mascarar os primeiros 6 dígitos
    $mascarado = '***.***.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    
    return $mascarado;
}?>