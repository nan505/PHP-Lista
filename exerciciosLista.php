<?php

// Exercício 1:
echo 'Iniciando estudos em PHP';

echo '<br><hr>';

// Exercício 2
$escola = 'Senac Americana';
echo $escola;

echo '<br><hr>';

// Exercício 3

/*
Criando o array "frutas", que contém informações para:
Banana nanica e laranja pera.
*/

$frutas = [
    ['Banana', 'Nanica'],
    ['Laranja', 'Pera']
];

// Exibindo os valores "Banana" e "Laranja" do array "frutas"
echo $frutas[0][0] . ' e ' . $frutas[1][0];

echo '<br><hr>';

// Exercício 4
$numeros = [10, 20, 30];
print_r($numeros);

echo '<br><hr>';

// Exercício 5
$frutas = ['Maçã', 'Banana', 'Laranja'];
echo $frutas[1];

echo '<br><hr>';

// Exercício 6
const PI = 3.14;
var_dump(PI);

echo '<br><hr>';

// Exercício 7
$alunos = [
    'nome' => 'Nan Santos',
    'curso' => 'T.I.',
    'idade' => 20
];
echo 'O aluno ' . $alunos['nome'] . ' estuda ' . $alunos['curso'];

echo '<br><hr>';

// Exercício 8
$infoEmpresa = [
    'nome' => 'Senac Americana',
    'funcionario' => 'Paulo Santos',
    'anoAtual' => '2026'
];
echo 'O array possui ' . count($infoEmpresa) . ' elementos!';
echo '<br>';
print_r(array_keys($infoEmpresa));

echo '<br><hr>';

// Exercício 9
$vampiros = ['Drácula', 'Conde Orlok', 'Alucard', 'Marceline'];
array_pop($vampiros);
array_shift($vampiros);
var_dump($vampiros);

echo '<br><hr>';

// Exercício 10
$carrinho = [];
array_push($carrinho, 'Bolinho');
array_push($carrinho, 'Salgadinho');
array_unshift($carrinho);
print_r($carrinho);

echo '<br><hr>';

// Exercício 11
$primeiroCarrinho = ['Balas', 'Refrigerante'];
$segundoCarrinho = ['Alface', 'Suco', 'Balas'];
$carrinho_total = array_merge($primeiroCarrinho, $segundoCarrinho);
$carrinho_total = array_unique($carrinho_total);
print_r($carrinho_total);

echo '<br><hr>';

// Exercício 12
$produtos = [
    [
        'Batata Pringles' => 10.99,
        'Bolacha' => 2.99,
        'Salgadinho' => 5.99 
    ]
];

asort($produtos);
var_dump($produtos);

echo '<br><hr>';

// Exercício 13
$carrinho = ['Arroz', 'Sabão', 'Feijão', 'Balinhas'];
unset($carrinho[1]);
echo '<pre>';
var_dump($carrinho);

echo '<br><hr>';

// Exercício 14
$carro_quatro = [
    'modelo' => 'Uno',
    'marca' => 'Fiat',
    'cor' => 'Branco'
];
echo 'Modelo: ' . $carro_quatro['modelo'] . '<br>Marca: ' . $carro_quatro['marca'] . '<br>Cor: ' . $carro_quatro['cor'];

echo '<br><hr>';

// Exercício 15
$anos = [2020, 2022, 2024, 2026];
arsort($anos);
array_values($anos);
var_dump($anos);

echo '<br><hr>';

// Exercício 16
echo 'php -S localhost:8000';

echo '<br><hr>';

// Exercício 17
echo 'O "echo" exibe apenas valores que são, podem ou foram convertidos para string, enquanto "var_dump" exibe todas as informações de uma variável, todos os valores de um array, etc. Exemplos a seguir:<br><br>Echo de uma variável: <br>';
echo $escola . '<br><br>';

echo 'var_dump de um array: <br>';
var_dump($carro_quatro);

echo '<br><hr>';

// Exercício 18
$dado = 'Dez';
echo $dado . '<br><br>';
$dado = 10;
echo $dado . '<br><br>';
$dado = 10.5;
echo $dado;

echo '<br><hr>';

// Exercício 19
$cidades = ['Americana', 'São Paulo', 'Limeira', 'Piracicaba', 'Belo Horizonte'];
echo $cidades[3];

echo '<br><hr>';

// Exercício 20
$usuario = [
    'login' => 'usuario@email.com',
    'senha' => 'senha123'
];

echo 'O login cadastrado é: ' . $usuario['login'];

echo '<br><hr>';

// Exercício 21
$pessoais = [
    'nome' => 'Ana',
];

$profissionais = [
    'cargo' => 'Dev'
];

$perfilCompleto = array_merge($pessoais, $profissionais);
var_dump($perfilCompleto);

echo '<br><hr>';

// Exercício 22
$compras = ['Leite', 'Pão', 'Ovos', 'Pão'];
$compras = array_unique($compras);
print_r($compras);

echo '<br><hr>';

// Exercício 23
$fila = ['Guto', 'Paulo', 'Laysla', 'Lucas'];
array_shift($fila);
array_push($fila, 'Einstein');
var_dump($fila);

echo '<br><hr>';

// Exercício 24
$carro_um = [
    'modelo' => 'Brasília',
    'marca' => 'Volkswagen',
    'cor' => 'Azul'
];

var_dump(array_values($carro_um));

echo '<br><hr>';

// Exercício 25
$linguagens = ['JavaScript', 'C#', 'Python', 'Java', 'C++'];
sort($linguagens);
var_dump($linguagens);

?>