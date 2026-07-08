<?php
function ordenarNomes($nomes)
{
    $lista = explode(",", $nomes);

    foreach ($lista as &$nome) {
        $nome = trim($nome);
    }

    sort($lista);

    return $lista;
}

print_r(ordenarNomes("Carlos, Ana, João, Maria"));
?>