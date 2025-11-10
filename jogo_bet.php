<?php
// Autor: Pedro Henrique da Rocha Oliveira
// Jogo estilo "Bet" - Aposta simples entre dois competidores

echo "=============================
";
echo "     JOGO DE APOSTAS BET     
";
echo "=============================

";

// 1. Pedir o nome do apostador
echo "Digite seu nome: ";
$nome = trim(fgets(STDIN));

// 2. Pedir valor para inserir na carteira
echo "Digite o valor que deseja apostar (em R$): ";
$valor = floatval(trim(fgets(STDIN)));

$carteira = $valor;
echo "\nOlá, $nome! Você tem R$" . number_format($carteira, 2, ',', '.') . " disponíveis.\n\n";

// 3. Exibir dois competidores
$competidores = ["Dragão Azul", "Tigre Dourado"];
echo "Competidores disponíveis:\n";
echo "1 - " . $competidores[0] . "\n";
echo "2 - " . $competidores[1] . "\n";

// Aposta do jogador
echo "\nEscolha seu competidor (1 ou 2): ";
$escolha = intval(trim(fgets(STDIN)));

if ($escolha != 1 && $escolha != 2) {
    echo "Escolha inválida! Tente novamente.\n";
    exit;
}

$apostado = $competidores[$escolha - 1];
echo "Você apostou no: $apostado\n";

// 4. Determinar vencedor aleatoriamente
$vencedorIndex = rand(0, 1);
$vencedor = $competidores[$vencedorIndex];

echo "\n🏁 Corrida acontecendo...\n";
sleep(2);
echo "E o vencedor é: $vencedor!!! 🎉\n\n";

// 5. Resultado final
if ($apostado == $vencedor) {
    $carteira *= 2;
    echo "Parabéns, $nome! Você venceu a aposta!\n";
    echo "Seu saldo agora é de R$" . number_format($carteira, 2, ',', '.') . "\n";
} else {
    $carteira = 0;
    echo "Que pena, $nome... Você perdeu a aposta.\n";
    echo "Seu saldo agora é de R$" . number_format($carteira, 2, ',', '.') . "\n";
}

echo "\n=============================\n";
echo "     Fim do jogo. Obrigado!  \n";
echo "=============================\n";
?>