
CREATE DATABASE simulados_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simulados_db;


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno', 'professor') NOT NULL DEFAULT 'aluno',
    aulas_concluidas TINYINT NOT NULL DEFAULT 0
);


CREATE TABLE questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pergunta TEXT NOT NULL,
    alternativaA VARCHAR(255) NOT NULL,
    alternativaB VARCHAR(255) NOT NULL,
    alternativaC VARCHAR(255) NOT NULL,
    alternativaD VARCHAR(255) NOT NULL,
    alternativaE VARCHAR(255) NOT NULL,
    resposta_correta CHAR(1) NOT NULL
);



INSERT INTO questoes
(pergunta, alternativaA, alternativaB, alternativaC, alternativaD, alternativaE, resposta_correta)
VALUES
('(OBJETIVA CONCURSOS - 2023) Considere as matrizes A = [[1 3 ; 2 4]] e B = [[2 5 ; 4 2]]. A diferença entre AB e BA é:', '[[2 −15 ; 12 −2]]', '[[2 15 ; 12 −2]]', '[[−2 −15 ; 12 −2]]', '[[−2 −15 ; −12 −2]]', '[[2 15 ; 12 2]]', 'A'),
('(OBJETIVA CONCURSOS - 2023) Assinale a alternativa que apresenta uma matriz identidade:', '[[0 0 ; 0 0]]', '[[1 0 ; 1 0]]', '[[1 1 ; 1 1]]', '[[1 0 ; 0 1]]', '[[1 0 0 ; 0 1 0]]', 'D'),
('(AVANÇASP - 2023) Considere as matrizes 2 × 2, A = [[x+y w ; z 10]] e B = [[7 √18 ; 5 x−y]]. Se A = B, então a soma x + y + z + w resulta em: (use √2 = 1,4)', '12,3', '12 + √18', '16,2', '18,2', '12√18', 'C'),
('(FUNDATEC - 2023) Dadas as matrizes A = (aij) de ordem 2 × 2, sendo aij = i^(j+1), e B = (bij) de ordem 2 × 2, sendo bij = j^(i−2), a matriz que representa A·B é:', '[[2 1/2 ; 12 10]]', '[[2 3/2 ; 12 10]]', '[[0 −0,5 ; −4 −8]]', '[[2 3/2 ; 12 18]]', '[[2 3/2 ; 5 9]]', 'B'),
('(VUNESP - 2023) Para existir o produto de duas matrizes A e B, nessa ordem, é necessário que o número de:', 'linhas da matriz A seja igual ao número de linhas da matriz B.', 'linhas da matriz A seja igual ao número de colunas da matriz B.', 'colunas da matriz A seja igual ao número de linhas da matriz B.', 'colunas da matriz A seja igual ao número de colunas da matriz B.', 'linhas e colunas da matriz A seja igual ao número de linhas e colunas da matriz B.', 'C'),
('(FUNDATEC - 2023) Considere as matrizes A de ordem 2 × 3, B de ordem 3 × 4 e In (identidade) de ordem n × n. Dentre as operações matriciais listadas abaixo, a única que NÃO é possível é:', 'A·B', 'A·I3', '2A + B', 'I4', '4A·B', 'C'),
('(FUNDATEC - 2023) Ao trocar a segunda linha pela terceira em uma matriz quadrada de ordem 5, com determinante diferente de zero, o seu determinante:', 'Mantém-se o mesmo.', 'Aumenta 5 vezes.', 'Resulta em zero.', 'É multiplicado por −1.', 'Reduz-se à metade.', 'D'),
('(IBADE - 2023) Assinale a alternativa que apresenta a soma das matrizes A = [[2 6 ; 4 3]] e B = [[5 3 ; 9 7]].', '[[3 3 ; 5 4]]', '[[6 8 ; 12 9]]', '[[7 9 ; 13 10]]', '[[8 10 ; 14 9]]', '[[7 10 ; 8 13]]', 'C'),
('(UNIL - 2023) Considere a matriz A = [[2 1 ; 3 1]]. Sobre a matriz A é possível afirmar que:', 'A é uma matriz invertível.', 'A é uma matriz linha.', 'A é uma matriz de ordem 3.', 'O determinante de A é positivo.', 'A é uma matriz diagonal.', 'A'),
('(UNIL - 2023) Considere as matrizes A = [[2 1 4 ; 3 1 −2]] e B = [[1 0 ; 2 −1 ; −1 −3]]. Assinale a alternativa que apresenta a matriz transposta de A·B.', '[[0 −13 ; 7 5]]', '[[5 −13 ; 7 0]]', '[[0 7 ; −13 5]]', '[[−13 0 ; 5 7]]', '[[7 0 ; 5 −13]]', 'C'),
('(VUNESP - 2023) Sendo as matrizes A = [[2 4 ; −5 3]] e B = [[x y ; 0 3]] comutativas no produto, o valor de x + y é:', '0', '1', '2', '3', '4', 'D'),
('(CETREDE - 2023) Encontre o valor de a + b + c, considerando que X = [[−2 3 ; 5 a]], Y = [[0 b ; 2 −3]] e X − Y = [[−2 2 ; c −1]].', '0', '−2', '8', '6', '−5', 'A'),
('(FUVEST - 2022) Considere a matriz A = [[−2 4 ; 6 −8]]. Sabendo-se que a sua inversa é A⁻¹ = [[1 1/2 ; m n]], o valor de m + n será:', '1', '1/2', '−1', '−1/2', '0', 'A'),
('(IBFC - 2023) Assinale a alternativa que identifica corretamente o produto dos elementos da terceira linha de uma matriz 3 × 4, preenchida linha a linha com os elementos 1, 3, 2, 4, 5, 2, 1, 6, 7, 8, 3, 2, nesta ordem.', '14', '42', '324', '1008', '336', 'E'),
('Qual é a matriz A = (aij) de ordem 2 × 3 cuja lei de formação é aij = 2i − j?', '[[1 3 ; 0 2 ; −1 1]]', '[[1 0 −1 ; 3 2 1]]', '[[−1 0 1 ; 1 2 3]]', '[[1 0 −1 ; 2 1 0]]', '[[0 −1 −2 ; 2 1 0]]', 'B'),
('Seja A = (aij) uma matriz quadrada de ordem 3 com aij = i·j. A soma dos elementos da diagonal principal de A é:', '10', '12', '13', '14', '18', 'D'),
('A matriz A = [[2 x−4 ; 5 3]] é simétrica. O valor de x é:', '5', '6', '7', '8', '9', 'E'),
('Dadas as matrizes A = [[1 2 ; 0 −1]] e B = [[2 0 ; 1 3]], a matriz 3A − 2B é:', '[[−1 6 ; 2 −9]]', '[[−1 6 ; −2 −9]]', '[[7 6 ; 2 3]]', '[[−1 6 ; −2 −3]]', '[[−7 −6 ; 2 9]]', 'B'),
('Sendo A = [[2 1 ; 0 3]] e B = [[1 −1 ; 2 0]], o produto A·B é igual a:', '[[2 −1 ; 0 0]]', '[[4 2 ; 6 0]]', '[[4 −2 ; 0 6]]', '[[2 −2 ; 4 2]]', '[[4 −2 ; 6 0]]', 'E'),
('Considere A = [[1 2 ; 3 4]] e B = [[0 1 ; −1 2]]. A matriz transposta de A + B é:', '[[1 3 ; 2 6]]', '[[1 2 ; 3 6]]', '[[1 3 ; 2 4]]', '[[1 2 ; 3 4]]', '[[−1 −2 ; −3 −6]]', 'B'),
('O determinante da matriz A = [[3 −2 ; 4 5]] é:', '−23', '7', '8', '19', '23', 'E'),
('Pela regra de Sarrus, o determinante da matriz [[1 2 3 ; 0 1 4 ; 5 6 0]] é:', '1', '39', '40', '79', '−1', 'A'),
('Uma matriz quadrada A de ordem 3 possui duas linhas proporcionais. Então o determinante de A é:', '1', '−1', '3', '0', 'diferente de zero', 'D'),
('Se A é uma matriz quadrada de ordem 3 e det A = 5, então det (2A) é igual a:', '10', '40', '30', '80', '125', 'B'),
('A inversa da matriz A = [[2 1 ; 5 3]] é:', '[[3 1 ; 5 2]]', '[[−3 1 ; 5 −2]]', '[[2 −1 ; −5 3]]', '[[3 −5 ; −1 2]]', '[[3 −1 ; −5 2]]', 'E'),
('Para qual valor de k a matriz A = [[2 4 ; 3 k]] NÃO admite inversa?', '2', '4', '6', '8', '12', 'C'),
('Se A é uma matriz invertível de ordem 2 e det A = 4, então o determinante da inversa de A é:', '1/4', '4', '−4', '−1/4', '0', 'A'),
('A matriz B = [[2 x ; −5 3]] é a inversa de A = [[3 1 ; 5 2]]. O valor de x é:', '1', '2', '−2', '−1', '0', 'D'),
('Pela regra de Cramer, no sistema 2x + y = 8 e x − y = 1, o valor de x é:', '2', '3', '4', '5', '9', 'B'),
('No sistema x + y + z = 6, x − y + z = 2 e 2x + y − z = 1, o determinante da matriz dos coeficientes é D = 6. Aplicando a regra de Cramer, o valor de z é:', '0', '1', '2', '6', '3', 'E');
