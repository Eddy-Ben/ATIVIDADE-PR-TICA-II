<?php


$frutas = [];
for ($i = 1; $i <= 5; $i++) {
    $frutas[] = readline("Digite a fruta $i: ");
}

sort($frutas);

echo "\nFrutas em ordem alfabética:\n";
foreach ($frutas as $f) {
    echo "- $f\n";
}

//https://www.udemy.com/course/modern-php/?couponCode=KEEPLEARNINGBR
//curso usado para este trabalho maquinifico
