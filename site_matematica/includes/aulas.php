<?php

if (!defined('TOTAL_AULAS')) {
    define('TOTAL_AULAS', 5);
}

$AULAS = [
    1 => [
        'titulo'    => 'Conceitos e tipos de matrizes',
        'descricao' => 'O que é uma matriz, como representá-la, lei de formação, tipos de matrizes e igualdade.',
    ],
    2 => [
        'titulo'    => 'Operações com matrizes',
        'descricao' => 'Adição, subtração, multiplicação por número, produto de matrizes e matriz transposta.',
    ],
    3 => [
        'titulo'    => 'Determinantes',
        'descricao' => 'Determinante de ordem 2 e 3 (regra de Sarrus), propriedades e teorema de Binet.',
    ],
    4 => [
        'titulo'    => 'Matriz inversa',
        'descricao' => 'Definição, condição de existência, cálculo da inversa de ordem 2 e propriedades.',
    ],
    5 => [
        'titulo'    => 'Sistemas lineares e regra de Cramer',
        'descricao' => 'Sistemas na forma matricial, classificação e resolução pela regra de Cramer.',
    ],
];
