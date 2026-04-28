<?php
echo "<br> (++var) <br>";
$numero = 5;
$a = ++$numero;
echo "Pré-incremento: var=$numero, resultado=$a<br>";

echo "<br> (var++) <br>";
$numero = 5;
$b = $numero++;
echo "Pós-incremento: var=$numero, resultado=$b<br>";

echo "<br> (--var) <br>";
$numero = 5;
$c = --$numero;
echo "Pré-decremento: var=$numero, resultado=$c<br>";

echo "<br> (var--) <br>";
$numero = 5;
$d = $numero--;
echo "Pós-decremento: var=$numero, resultado=$d<br>";
?>