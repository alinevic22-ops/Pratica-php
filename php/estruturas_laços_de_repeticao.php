<?php
echo"Laços/ Estruturas de repetição <br><br>";

// for

for ($i = 1; $i <= 15; $i ++ ) {
echo "Número $i <br>";
}

for ($j = 35; $j >5; $j -- ) {
    echo "Diminuindo  $j <br>";
}

//while

$contador = 1;

while ( $contador <= 10) {
    echo "Número $contador <br>";

    $contador++;
}

// loop inifito $contador--;

// array

$frutas = ['maça', 'banana', 'morango', 'abacaxi','melão','caqui'];

foreach ($frutas as $frutas) {
    echo "Fruta: $frutas <br>";
}

// array assoc.valor

$pessoas = [
    'Mateus' => 40000,
    'Clara' => 50000,
    'João' => 8580,
    'Mário'=> 4871,
    'Maria'=> 15000,
];

// só marca valores 
echo'->' . $pessoas ['Clara'] . "<br>";

// marca os dados do salário

foreach ($pessoas as $pessoas => $salario) {
    echo "Dados: $pessoas ganha $salario <br>";
}
?>