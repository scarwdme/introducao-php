<?php
function incrementarVisitas() {
    static $visitas = 0;
    $visitas++;
    return $visitas;
}

echo "Visita número: " . incrementarVisitas() . "<br>";
echo "Visita número: " . incrementarVisitas() . "<br>";
echo "Visita número: " . incrementarVisitas() . "<br>";
echo "Visita número: " . incrementarVisitas() . "<br>";
?>