<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificação</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 600px;
            text-align: center;
        }

        header {
            margin-bottom: 25px;
        }

        h1 {
            color: #333;
        }

        p {
            margin: 12px 0;
            color: #555;
            font-size: 16px;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Funções de Verificação de Tipo</h1>
        </header>

        <?php

        $valor1 = "12345";
        if (is_numeric($valor1)) {
            echo "<p>$valor1 é um número.</p>";
        } else {
            echo "<p>$valor1 não é um número.</p>";
        }

        $valor2 = 10;
        if (is_int($valor2)) {
            echo "<p>$valor2 é um inteiro.</p>";
        } else {
            echo '<p>$valor2 não é um inteiro.</p>';
        }

        $valor3 = 3.14;
        if (is_float($valor3)) {
            echo '<p>$valor3 é um número de ponto flutuante.</p>';
        } else {
            echo '<p>$valor3 não é um número de ponto flutuante.</p>';
        }

        ?>

    </div>

</body>
</html>