<?php

$a = 15;
$b = 8;

echo "Valores: a = $a, b = $b<br><br>";

// Maior que
echo "a > b: " . ($a > $b ? "true" : "false") . "<br>";

// Menor que
echo "a < b: " . ($a < $b ? "true" : "false") . "<br>";

// Maior ou igual
echo "a >= b: " . ($a >= $b ? "true" : "false") . "<br>";

// Menor ou igual
echo "a <= b: " . ($a <= $b ? "true" : "false") . "<br><br>";

// Módulo
echo "a % b = " . ($a % $b) . "<br>";

// Par ou ímpar
echo "10 é par? " . (10 % 2 == 0 ? "Sim" : "Não") . "<br>";
echo "11 é par? " . (11 % 2 == 0 ? "Sim" : "Não") . "<br>";
?>