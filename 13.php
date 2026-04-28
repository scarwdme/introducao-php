<?php
$global = "global";

function testeEscopo() {
    $local = "local";
    
    echo "Local: $local<br>";
    
    global $global;
    echo "Global acessada: $global<br>";
}

testeEscopo();

// Fora da função
echo "Global fora da função: " . $global . "<br>";
?>