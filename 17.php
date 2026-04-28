<?php
echo "BOOLEAN TRUE<br>";
$booleano_true = true;

// pra INT
$int_true = (int) $booleano_true;
var_dump($int_true);
echo "<br>Boolean true para INT: $int_true<br>";

// pra STRING
$str_true = (string) $booleano_true;
var_dump($str_true);
echo "<br>Boolean true para STRING: '$str_true'<br>";

// pra FLOAT
$float_true = (float) $booleano_true;
var_dump($float_true);
echo "<br>Boolean true para FLOAT: $float_true<br>";

echo "<br>Boolean False<br>";
$booleano_false = false;

// int
$int_false = (int) $booleano_false;
var_dump($int_false);
echo "<br>Boolean false para INT: $int_false<br>";

// string
$str_false = (string) $booleano_false;
var_dump($str_false);
echo "<br>Boolean false para STRING: '$str_false' (vazio)<br>";

// float
$float_false = (float) $booleano_false;
var_dump($float_false);
echo "<br>Boolean false para FLOAT: $float_false<br>";
?>