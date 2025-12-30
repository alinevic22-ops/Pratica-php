<?php

echo"Praticando conhecimento <br><br>";

// operadores

$a = "30";
$b= "3";
$c= "100";

echo "Multiplicação  " . ($a * $b) . "<br><br>";

echo "Soma  " . ($c + $b)  . "<br><br>";

echo "Subst. negativa  " . ($b - $c) . "<br><br>";

echo "Divisão  " . ($a / $b)  . "<br><br>";

echo "Subst  " . ($b / $c)  . "<br><br>";


// == , ===, !=

echo "Igualdade:  ". ($a === $b ? "Verdadeiro" : "Falso") . "<br><br>";

echo "Comparação:   ". ($c == $b ? "Verdadeiro" : "Falso") . "<br><br>";

echo "Atribuição:  ". ($a + $b ? "Verdadeiro" : "Falso") . "<br><br>";

// while 

$i = 25;
while ($i  <= 50) {
    echo $i;
    $i++ ; 
}
echo '<hr>';

for ($i = 0; $i <= 10; $i++) {  
    echo $i;        
    $i++ ;
    print_r($i);
    echo"</pre>";
}
echo '<hr>';

$nome = ' Mariana  ';
$idade =  25 ;

echo $nome  .' idade '. $idade;
echo '<hr>';

$a = false;
$b = false;

var_dump($a || $b) ;
echo '<hr>';

function saudacao ($nome) {     
    return  "Olá, $nome";
}

echo saudacao ("Blog ");
echo '<hr>';

$idade = 15;
if ($idade >= 18) { 
    echo "Você é maior de idade ";
}else { 
    echo "Você não é maior de idade";
}
echo '<hr>';



$frutas = ['banana' =>  ' B ', 'morango' =>  ' M ','uva' =>  ' U '];

foreach ($frutas as $frutas => $categoria) {  
    echo $frutas . '  da categoria' . $categoria . '<br>';
}

echo '<hr>';


class Pessoa {
    public $nome;
    public $idade;

    public function saudacao () {
    return "Olá, me chamo " . $this->nome;
    }
}
    $pessoa = new Pessoa();
    $pessoa->nome = "PEDRO JOSE";
    echo $pessoa -> saudacao();

 echo '<hr>';

 $velocide = 350 ;

if ($velocide > 200) {
    echo " Vai encontrar jesus";
}elseif ($velocide > 80) {  
    echo "Acima do limite";
}elseif ($velocide > 60) {
    echo "Aceitável";
}elseif ($velocide > 30) {
    echo "Acelera mais um pouco";
} else {
    echo "Muito lento";
}
 echo '<hr>';

 $nota = 8.9;

if ($nota > 9) {
    echo "Você tirou nota alta !<br><br>";
} elseif ($nota > 4 ) {
 echo "Você tirou uma nota boa <br><br>";
} else { 
    echo "Você tirou uma nota ruim <br><br>";
}

$salario = 2500;

if ($salario > 2000) {
    echo "O seu salário é bom ! <br><br>";
} else {  
    echo "O seu salário é ruim ! <br><br>";
}

$frutas = ['Maça', 'Banana','Uva'];

foreach ($frutas as $frutas) {
    echo "Fruta $frutas <br>";
}

$carros = ['Hb20', 'Gol','Fox','Ecosport'];

 foreach ($carros as $carros) {
    echo "Carros atualizados ($carros) <br>";
 }

  echo '<hr>';


for ($i = 0; $i < 20; $i++) {
    echo "Número $i <br>";
}

 echo '<hr>';

 for ($j = 35; $j > 5; $j--); {
    echo "Diminuindo $j <br>";
 }

  echo '<hr>';

  $saldo = 515;

  echo "$saldo <br><br>";

  $saldo -= 520;

  echo "$saldo <br><br>";


   echo '<hr>';

?>


