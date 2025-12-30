<?php
 // variaveis e tipos de dados

   echo "Variaveis e tipos de dados <br><br>";

  
   
   // Variaveis
   $nome ="Sofia";
   echo "Olá meu nome é $nome <br><br>";

   $sobrenome = "Batista";
   $nomecompleto = $nome . "  " . $sobrenome;
   echo " o meu nome completo é $nomecompleto<br><br>";

   // inteiro

$idade = "45";
echo "eu tenho $idade anos <br><br>"; 

$altura = 1.85;
echo "minha alltura é $altura <br><br>";
$somarAltura = $altura + .08;
echo "$somarAltura<br><br>";

// verdadeiro ou falso 
$maiorDeIdade = true;
$podeDirigir = false;

echo "$maiorDeIdade <br><br>";


$frutas[] = "melão";
echo "$frutas[3] <br><br>";

//operadores aritmeticos 

$a = "20";
$b = "2";
$c="20";

echo "subtração                          " . ($a - $b) . "<br><br>" ;

echo "soma:   " . (10 + 5 ) . "<br><br>";

echo "divisão   " . ($a / $c) . "<br><br>";

echo "Subnegativa   "   . (  $b - $c ) . "<br><br>";

echo "multiplicação = " .  ($a * $c) . "<br><br>";


// ==, === , != 

echo " Igualdade = " . ($a == $c ? "Verdadeiro" : "Falso") . "<br><br>";
 
echo " Identico = " . ($a == $b ? "Verdadeiro" : "Falso") . "<br><br>";
echo " Comparação = " . ($a != $b ? "Verdadeiro" : "Falso") . "<br><br>";

//Operaçoes logicos 
//&& and - se duas for verdadeiras 
// || or - se uma apenas for verdadeira
// ! not -  inverte o booleano

$idade = 20;
$temCarteira = false;

echo "Deve tirar a carteira ? " . (($idade >= 18 && !$temCarteira) ? "sim" : "não") . "<br><br>";
echo "É maior de idade ? " . (($idade >= 18 && !$temCarteira) ? "sim" : "não") . "<br><br>";

// operadores de atribuição
$saldo =  150;

// saldo = saldo
$saldo += 100;

echo "$saldo <br><br>";

$saldo *= 100;

echo "$saldo <br><br>";

$saldo -= 100;

echo "$saldo <br><br>";

$saldo /= 100;

echo "$saldo <br><br>";



$format = '(%1$2d = %1$04b) = (%2$2d = %2$04b)'
        . ' %3$s (%4$2d = %4$04b)' . "\n";

echo <<<EOH
 ---------     ---------  -- ---------
 resultado     valor      op teste
 ---------     ---------  -- ---------
EOH;


/*
 * Agora os exemplos
 */

$values = array(0, 1, 2, 4, 8);
$test = 1 + 4;

echo "\n Operador de bit E \n";
foreach ($values as $value) {
    $result = $value & $test;
    printf($format, $result, $value, '&', $test);
}

echo "\n Operador de bit OU inclusivo \n";
foreach ($values as $value) {
    $result = $value | $test;
    printf($format, $result, $value, '|', $test);
}

echo "\n Operador de bit OU Exclusivo (XOR) \n";
foreach ($values as $value) {
    $result = $value ^ $test;
    printf($format, $result, $value, '^', $test);
}
?>