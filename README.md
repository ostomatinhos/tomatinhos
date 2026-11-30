# Gamma Academy

Gamma Academy é um site de cursos de matemática fictício, desenvolvido com fins educacionais como exercício de PHP puro com MySQL. O curso disponível trata de **matrizes**, para o 2º ano do ensino médio, indo do conceito de matriz até a matriz inversa e a regra de Cramer.

## Membros

- Benjamin (Machikko)
- Ricardo Godoy (rick8011)
- Enzo Rafael (enzo.cardoso)
- Rhael Machado Meireles (parrafagit)
- Nicolas Camargo Cecato
## Objetivo 

Este projeto foi desenvolvido com o objetivo de praticar:

- Desenvolvimento Web
- HTML
- CSS
- PHP
- SQL
- MySQL
- phpMyAdmin
- XAMPP
- Estruturação de repositórios
- Controle de acesso por tipo de usuário (aluno e professor)

## Linguagens e tecnologias utilizadas

- **PHP** (com PDO para acesso ao banco)
- **HTML5**
- **CSS3** (inclusive as matrizes e frações, desenhadas apenas com HTML e CSS)
- **MySQL** (banco de dados)


## Estrutura do projeto

```
site_matematica/
├── index.php                     
├── logout.php                    
├── database.sql                  
├── LEIA-ME.txt                   
│
├── config/
│   ├── conexao.php               
│   └── auth.php                  
│
├── includes/
│   ├── header.php                
│   ├── footer.php                
│   ├── menu_aulas.php            
│   ├── aulas.php                 
│   └── matematica.php            
│
├── css/
│   └── style.css                 
│
├── aluno/
│   ├── cadastro.php              
│   ├── login.php                 
│   ├── aula1.php ... aula5.php   
│   ├── prova1.php                
│   └── corrigir.php              
│
└── professor/
    ├── cadastro.php              
    ├── login.php                 
    ├── listar.php                
    ├── cadastrar.php             
    ├── editar.php                
    └── excluir.php               
```

## Conteúdo do curso

| Aula | Assunto |
| ---- | ------- |
| 1 | Conceitos e tipos de matrizes (ordem, elementos, lei de formação, matriz identidade, igualdade) |
| 2 | Operações (soma, subtração, número vezes matriz, transposta e produto de matrizes) |
| 3 | Determinantes (ordem 2, regra de Sarrus, propriedades e teorema de Binet) |
| 4 | Matriz inversa (definição, condição de existência, inversa de ordem 2 e equações matriciais) |
| 5 | Sistemas lineares e regra de Cramer |

## Funcionalidades

- Página inicial com a lista de aulas e o status de cada uma (bloqueada, liberada ou concluída)
- Cadastro e login separados para aluno e professor, com senha armazenada em hash
- Aulas liberadas em sequência: ao finalizar uma aula, a próxima é desbloqueada
- Menu lateral com o progresso nas aulas
- Matrizes, determinantes e frações exibidos com HTML e CSS, sem bibliotecas externas
- Simulado com 10 questões sorteadas entre as 30 do banco, com alternativas de A até E
- Correção automática, com acertos, erros, nota de 0 a 10 e gabarito
- Área do professor com cadastro, edição, listagem e exclusão de questões (com confirmação)
- Totalmente responsivo



### Como escrever matrizes nas questões

Na área do professor, escreva a matriz entre colchetes duplos, com os elementos separados por espaço e as linhas por ponto e vírgula. O site desenha a matriz automaticamente:

```
A = [[1 2 ; 3 4]]
```

## ⚠️ Aviso de Direitos Autorais

Este projeto foi desenvolvido apenas para fins educacionais, de estudo e demonstração técnica.
Parte das questões do simulado foi adaptada de provas de concursos públicos e exames anteriores, e pertence às respectivas bancas organizadoras e detentores de direitos autorais.
Este projeto não reivindica a propriedade de qualquer conteúdo protegido por direitos autorais e não possui afiliação, parceria ou endosso oficial de bancas, instituições de ensino, editoras ou empresas relacionadas.
Caso algum titular de direitos considere que determinado conteúdo viola seus direitos, entre em contato para que as medidas apropriadas possam ser tomadas.

## Declaração de uso de IA

Foi utilizada Inteligência Artificial como ferramenta de auxílio durante o desenvolvimento do projeto, especificamente para suporte na elaboração, organização e ajustes do código CSS e algumas funções como a correção de questões. A IA foi utilizada 
como recurso de consulta e orientação. Parte do projeto foi reutilizada de projetos antigos.
