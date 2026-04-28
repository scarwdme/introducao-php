<?php
$texto = "Bem-vindo ao PHP";

// strtoupper
$maiuscula = strtoupper($texto);
echo "Maiúscula: $maiuscula<br>"; 

// strtolower
$minuscula = strtolower($texto);
echo "Minúscula: $minuscula<br>";

// strlen 
$comprimento = strlen($texto);
echo "Comprimento: $comprimento<br>";

// str_replace
$novo_texto = str_replace("PHP", "JavaScript", $texto);
echo "Substituído: $novo_texto<br>";  
?>