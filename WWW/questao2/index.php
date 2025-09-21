<?php


$numeros = [];
for ($i = 1; $i <= 10; $i++) {
    $numeros[] = (int) readline("Digite o número $i: ");
}

$pares = [];
$impares = [];

foreach ($numeros as $n) {
    if ($n % 2 == 0) {
        $pares[] = $n;
    } else {
        $impares[] = $n;
    }
}

echo "\nNúmeros pares: " . implode(", ", $pares) . "\n";
echo "Números ímpares: " . implode(", ", $impares) . "\n";
