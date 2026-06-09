<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numéricas</title>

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
            width: 650px;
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
            <h1>Funções Numéricas</h1>
        </header>

        <?php

        $numero = 1234.5678;
        echo "<p>Número formatado: " . number_format($numero, 2, ',', '.') . "</p>";

        $numero2 = 3.14159;
        echo "<p>O número arredondado é: " . round($numero2, 2) . "</p>";

        $numero3 = 4.2;
        echo "<p>O número arredondado para cima é: " . ceil($numero3) . "</p>";

        $numero4 = 4.8;
        echo "<p>O número arredondado para baixo é: " . floor($numero4) . "</p>";

        $numero5 = -10;
        echo "<p>O valor absoluto é: " . abs($numero5) . "</p>";

        $numero6 = rand(1, 100);
        echo "<p>Número aleatório entre 1 e 100: " . $numero6 . "</p>";

        $num1 = 10;
        $num2 = 20;
        echo "<p>O número máximo é: " . max($num1, $num2) . "</p>";

        echo "<p>O número mínimo é: " . min($num1, $num2) . "</p>";

        $base = 2;
        $expoente = 3;
        echo "<p>2 elevado a 3 é: " . pow($base, $expoente) . "</p>";

        $numero7 = 16;
        echo "<p>A raiz quadrada de 16 é: " . sqrt($numero7) . "</p>";

        ?>

    </div>

</body>
</html>