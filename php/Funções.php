<?php
 echo"Funções  <br><br>";

 function boasVindas(): void {     
    echo "Seja Bem-Vindo! <br><br>";
 }


 boasVindas();


function boasVindas2($nome): void {
    echo "Seja bem-vindo $nome! <br><br>";
}

boasVindas2(nome: "Clara");

$meuNome = "Gabriel";

boasVindas2(nome: "$meuNome");

function soma($a, $b): mixed {
    return $a + $b;
}

$resultado = soma (a:4, b:5);
echo " O resultado foi $resultado <br><br>";


//funções da linguagem

$tamanho = strlen(string: "Este é o meu texto pronto, fazer uma simulação para o enem" );   
echo "O tamanho do texto é $tamanho<br><br>";

$cores = ["verde", "azul"];

print_r($cores);    

array_push ($cores, "vermelho");







?>