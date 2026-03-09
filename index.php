<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisão HTML e CSS</title>
    <style>
        body{
            background-color: #a8f6b2;
            color: #ffffff;
        }

        h1{
            color: #000000;
            text-align: center;
        }

        #sub1{
            color: #ffb3a9;
        }

        img{
            width: 500px;
            height: 300px;
        }

        #centro{
            position: relative;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
    <h1>Bem-vindo ao meu diário online</h1>
    <div id="centro">
        <img src="img1.jpg">
    </div>
    <h3 id="sub1">Meu nome é Ludson e eu tenho 25 anos de idade</h3>
    <p>Eu sou <strong>Engenheiro de Software</strong>, trabalho como professor na Rede Estadual de Ensino <br/>do Paraná e também trabalho como Analista de Suporte em uma universidade particular.</p>
    <h3>Meus hobies são:</h3>
    <ul>
        <li>Programar sites</li>
        <li>Assistir filmes de ficção científica</li>
        <li>Ler livros de programação</li>
    </ul>
</body>
</html>