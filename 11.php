<?php
$alunos = [
    [
        "nome" => "Icaro",
        "notas" => [8.5, 9.0, 7.5]
    ],
    [
        "nome" => "Renata",
        "notas" => [9.5, 8.0, 9.5]
    ],
    [
        "nome" => "Lucas",
        "notas" => [7.0, 7.5, 8.0]
    ]
];

echo "Nome do primeiro aluno: " . $alunos[0]["nome"] . "<br>";
echo "Primeira nota do Icaro: " . $alunos[0]["notas"][0] . "<br>";
echo "Segunda nota da Renata: " . $alunos[1]["notas"][1] . "<br>";

$lucas_notas = $alunos[2]["notas"];
$media = array_sum($lucas_notas) / count($lucas_notas);
echo "Média do Lucas: " . number_format($media, 2) . "<br>";

foreach ($alunos as $aluno) {
    echo "\nAluno: " . $aluno["nome"] . "<br>";
    foreach ($aluno["notas"] as $indice => $nota) {
        echo "  Nota " . ($indice + 1) . ": $nota<br>";
    }
}
?>