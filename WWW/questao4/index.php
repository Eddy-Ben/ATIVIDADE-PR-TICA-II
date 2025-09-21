<?php


$matriz1 = [];
$matriz2 = [];
$resultado = [];


echo "Digite os valores da primeira matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz1[$i][$j] = (int) readline("M1[$i][$j]: ");
    }
}


echo "Digite os valores da segunda matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz2[$i][$j] = (int) readline("M2[$i][$j]: ");
    }
}

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}

echo "\nMatriz resultante:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $resultado[$i][$j] . "\t";
    }
    echo "\n";
}
