<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String</title>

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
            width: 700px;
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

        .resultado-array {
            color: #555;
            margin: 12px 0;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Funções de String</h1>
        </header>

        <?php

        $texto = "Olá, mundo!";
        echo "<p>O comprimento da string é: " . strlen($texto) . "</p>";

        $texto3 = "Olá, mundo!";
        $texto3 = str_replace("mundo", "PHP", $texto3);
        echo "<p>A string após a substituição é: " . $texto3 . "</p>";

        $texto4 = "Olá, mundo!";
        echo "<p>Os primeiros 5 caracteres são: " . substr($texto4, 0, 5) . "</p>";

        $texto5 = "OLÁ, MUNDO!";
        echo "<p>A string em minúsculas é: " . strtolower($texto5) . "</p>";

        $texto6 = "olá, mundo!";
        echo "<p>A string em maiúsculas é: " . strtoupper($texto6) . "</p>";

        $texto7 = "olá, mundo!";
        echo "<p>A string com a primeira letra maiúscula é: " . ucfirst($texto7) . "</p>";

        $texto8 = "   Olá, mundo!   ";
        echo "<p>A string sem espaços em branco é: '" . trim($texto8) . "'</p>";

        $texto9 = "Olá, mundo!";
        $partes = explode(" ", $texto9);

        echo "<p>As partes da string são:</p>";
        echo "<div class='resultado-array'>";
        print_r($partes);
        echo "</div>";

        $texto10 = implode(" ", $partes);
        echo "<p>A string reconstruída é: " . $texto10 . "</p>";

        $texto11 = "Olá, mundo!";
        $posicao = strpos($texto11, "mundo");
        echo "<p>A posição da substring 'mundo' é: " . $posicao . "</p>";

        $nome = "davi";
        $idade = 16;
        $mensagem = sprintf("Meu nome é %s e tenho %d anos.", $nome, $idade);
        echo "<p>" . $mensagem . "</p>";

        ?>

    </div>

</body>
</html>