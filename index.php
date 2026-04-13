Exercicio 01
<?php
for ($i = 1; $i <= 500; $i++) {
    echo $i . " ";
}
?>
Exercicio 02
<?php
for ($i = 20; $i >= 1; $i--) {
    echo $i . " ";
}
?>
Exercicio 03
<?php
$num = (int)readline("Digite um número para ver a tabuada: ");

for ($i = 1; $i <= 10; $i++) {
    $resultado = $num * $i;
    echo "$num x $i = $resultado\n";
}
?>
Exercicio 04
<?php
$soma = 0;
for ($i = 1; $i <= 100; $i++) {
    $soma += $i;
}
echo "A soma total de 1 a 100 é: $soma";
?>
Exercicio 05
<?php
$n = (int)readline("Digite um número inteiro positivo: ");
$fatorial = 1;

if ($n < 0) {
    echo "Número inválido.";
} else {
    for ($i = $n; $i > 1; $i--) {
        $fatorial *= $i;
    }
    echo "O fatorial de $n é: $fatorial";
}
?>
Exercicio 06
<?php
do {
    echo "\n--- MENU ---\n";
    echo "1. Home\n";
    echo "2. Cadastro\n";
    echo "3. Login\n";
    echo "4. Sair\n";
    $opcao = readline("Escolha uma opção: ");

    switch ($opcao) {
        case '1': echo "Você acessou a Home.\n"; break;
        case '2': echo "Área de Cadastro.\n"; break;
        case '3': echo "Página de Login.\n"; break;
        case '4': echo "Saindo...\n"; break;
        default: echo "Opção inválida!\n";
    }
} while ($opcao != '4');
?>
Exercicio 07
<?php
$soma = 0;
while (true) {
    $num = (float)readline("Digite um número (0 para parar): ");
    if ($num == 0) break;
    $soma += $num;
}
echo "A soma total dos números digitados é: $soma";
?>
Exercicoi 08
<?php
$numeroSecreto = 742589; // Número escolhido
$tentativa = 0;

echo "Tente adivinhar o número secreto entre 1 e 1.000.000!\n";

while ($tentativa != $numeroSecreto) {
    $tentativa = (int)readline("Qual o seu palpite? ");

    if ($tentativa < $numeroSecreto) {
        echo "Muito baixo! Tente novamente.\n";
    } elseif ($tentativa > $numeroSecreto) {
        echo "Muito alto! Tente novamente.\n";
    } else {
        echo "Parabéns! Você acertou o número $numeroSecreto.";
    }
}
?>