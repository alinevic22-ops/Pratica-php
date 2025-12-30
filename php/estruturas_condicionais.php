<?php

echo"Estruturas condicionais <br><br>";
$idade = 25;

if ($idade >= 19){
    echo "Voce é maior de idade <br><br>";
}

$salario = 1200;

if ($salario > 2000) {
    echo "O seu salário é bom ! <br><br>";
} else {  
    echo "O seu salário é ruim ! <br><br>";
}

$nota = 5.6;

if ($nota > 9) {
    echo "Você tirou nota alta !<br><br>";
} elseif ($nota > 6) {
 echo "Você tirou uma nota boa <br><br>";
} else { 
    echo "Você tirou uma nota ruim <br><br>";
}



$velocide = 65;

if ($velocide > 100) {
    echo "Muito rápido";
} elseif ($velocide >80) {
    echo "Acima do limite";
} elseif ($velocide > 60 ) {
    echo "Aceitável";
} else {
    echo "Está muito lento";
}






?>