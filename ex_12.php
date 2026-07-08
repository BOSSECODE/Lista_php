<?php
function analisarProdutos($produtos, $pesquisa)
{
    $maior = $produtos[0];
    $menor = $produtos[0];
    $soma = 0;
    $encontrado = "Produto não encontrado.";

    foreach ($produtos as $produto) {
        if ($produto["preco"] > $maior["preco"]) {
            $maior = $produto;
        }

        if ($produto["preco"] < $menor["preco"]) {
            $menor = $produto;
        }

        $soma += $produto["preco"];

        if (strtolower($produto["nome"]) == strtolower($pesquisa)) {
            $encontrado = $produto;
        }
    }

    return [
        "Produto Mais Caro" => $maior,
        "Produto Mais Barato" => $menor,
        "Média dos Preços" => $soma / count($produtos),
        "Pesquisa" => $encontrado
    ];
}

$produtos = [
    ["nome"=>"Arroz","preco"=>30],
    ["nome"=>"Feijão","preco"=>12],
    ["nome"=>"Macarrão","preco"=>8]
];

print_r(analisarProdutos($produtos,"Feijão"));
?>