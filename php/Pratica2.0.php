<?php
// incremento e decremento    
echo 'Pós-incremento:', PHP_EOL;
$a = 5;
var_dump($a++);
var_dump($a);

echo 'Pré-incremento:', PHP_EOL;
$a = 5;
var_dump(++$a);
var_dump($a);

echo 'Pós-decremento:', PHP_EOL;
$a = 5;
var_dump($a--);
var_dump($a);

echo 'Pré-decremento:', PHP_EOL;
$a = 5;
var_dump(--$a);
var_dump($a);


// operaçõa de execução
$output = `ls -al`;
echo "<pre>$output</pre>";


//inteiro literais 
$a = 1234; // numero decimal
$a = 0123; // numero octal
$a = 0o123; //numero octal php 8.1.0
$a = 0X1A; // numero hexadecimal
$a = 0B111111111; // numero binário ( equivalente a 255 em decimal)
$a = 1_234_567; //numero decimal php 7.4.0

// construção de objetos
class foo
{
    function do_foo()
    {
        echo "Fazendo foo.";
    }
}

$bar = new foo;
$bar->do_foo();

// converter objetos 
$obj = (object) array('1' => 'foo');
var_dump(isset($obj->{'1'})); // exibe 'bool(true)'

// Descontinuado a partir do PHP 8.1
var_dump(key($obj)); // exibe 'string(1) "1"'

// ponto flutuante 
$a = 1.234;
$b = 1.2e3;
$c = 7E-10;
$d = 1_234.567; // a partir do php 7.4.0

// EXEMPLO
$a = 1.23456789;
$b = 1.23456780;
$epsilon = 0.00001;

if (abs($a - $b) < $epsilon) {
    echo "iguais";
}
 // ENUMERAÇÃO BSC
 enum Suit
{
    case Hearts;
    case Diamonds;
    case Clubs;
    case Spades;
}

function do_stuff(Suit $s)
{
    // ...
}

do_stuff(Suit::Spades);


//CHAMÁVEIS 
function foo(callable $callback) {
    $callback();
}

//BOLEANOS 

$foo = True; // atribui o valor True para $foo

//EXEMPLO
$action = "show_version";
$show_separators = true;

// == É um operador que testa
// igualdade e retorna um booleano.
if ($action == "mostrar_versao") {
    echo "A versão é 1.23";
}

// isto não é necessário ...
if ($exibir_separadores == TRUE) {
    echo "<hr>\n";
}

// ... porque pode simplesmente ser escrito assim:
if ($exibir_separadores) {
    echo "<hr>\n";
}

?>