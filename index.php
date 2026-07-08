<?php
include("funcoes.php");

echo calcularIMC(70,1.75)."<br>";
echo validarEmail("teste@gmail.com") ? "Email válido<br>" : "Email inválido<br>";
echo gerarSenha(10)."<br>";
echo contarVogais("Programação")."<br>";
echo inverterTexto("PHP")."<br>";
echo calcularIdade(2007)."<br>";
echo converterMoeda(100,5.40)."<br>";
echo formatarTelefone("47999998888")."<br>";
echo saudacao()."<br>";
echo senhaForte("Senha123") ? "Senha forte" : "Senha fraca";
?>