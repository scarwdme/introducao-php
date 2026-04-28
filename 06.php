<?php
$a = 10;
$b = 10;

var_dump($a == $b);
var_dump($a === $b);
var_dump($a != $b);
var_dump($a !== $b);

echo "<br>";

if ($a == $b) {
    echo "Valores são iguais (com conversão)<br>";
}

if ($a === $b) {
    echo "Valores são identicos<br>";
} else {
    echo "Valores não são idênticos (tipos diferentes)<br>";
}
?>