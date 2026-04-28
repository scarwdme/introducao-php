<?php
echo "Teste isset() e empty()<br><br>";

$texto = "Olá";
$vazio = "";
$zero = 0;
$falso = false;
$nulo = null;

// isset
echo "isset(texto): " . (isset($texto) ? "true" : "false") . "<br>";
echo "isset(vazio): " . (isset($vazio) ? "true" : "false") . "<br>";
echo "isset(zero): " . (isset($zero) ? "true" : "false") . "<br>";
echo "isset(falso): " . (isset($falso) ? "true" : "false") . "<br>";
echo "isset(nulo): " . (isset($nulo) ? "true" : "false") . "<br>";
echo "isset(indefinida): " . (isset($indefinida) ? "true" : "false") . "<br>";
echo "<br>";

// empty
echo "empty(texto): " . (empty($texto) ? "true" : "false") . "<br>";
echo "empty(vazio): " . (empty($vazio) ? "true" : "false") . "<br>";
echo "empty(zero): " . (empty($zero) ? "true" : "false") . "<br>";
echo "empty(falso): " . (empty($falso) ? "true" : "false") . "<br>";
echo "empty(nulo): " . (empty($nulo) ? "true" : "false") . "<br>";
echo "empty(indefinida): " . (empty($indefinida) ? "true" : "false") . "<br>";

?>