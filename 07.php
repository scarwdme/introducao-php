<?php
$ativo = true;
$admin = false;
$logado = true;

if ($ativo && $logado){
    echo "Usuário está ativo e logado<br>";
}

if ($admin || $logado) {
    echo "É admin OU está logado<br>";
}

if (!$admin) {
    echo "Não é admin<br>";
}

if (($ativo && $logado) && !$admin) {
    echo "Ativo, logado, mas não é admin<br>";
}
?>