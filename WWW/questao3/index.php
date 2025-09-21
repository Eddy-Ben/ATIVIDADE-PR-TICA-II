<?php


$produtos = [];

for ($i = 1; $i <= 4; $i++) {
    $nome = readline("Nome do produto $i: ");
    $qtd = (int) readline("Quantidade: ");
    $preco = (float) readline("Preço unitário: ");
    $produtos[] = [
        "nome" => $nome,
        "quantidade" => $qtd,
        "preco" => $preco,
        "total" => $qtd * $preco
    ];
}

echo "\n%-15s %-10s %-10s %-10s\n";
printf("%-15s %-10s %-10s %-10s\n", "Produto", "Qtd", "Preço", "Total");
echo str_repeat("-", 50) . "\n";

foreach ($produtos as $p) {
    printf("%-15s %-10d %-10.2f %-10.2f\n",
        $p["nome"], $p["quantidade"], $p["preco"], $p["total"]);
}
