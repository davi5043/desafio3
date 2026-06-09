<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array</title>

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
            <h1>Funções de Array</h1>
        </header>

        <?php

        $array = [1, 2, 3, 4, 5];
        echo "<p>O número de elementos no array é: " . count($array) . "</p>";

        $array2 = [1, 2, 3];
        array_push($array2, 4, 5);
        echo "<p>Array após adicionar elementos: " . implode(", ", $array2) . "</p>";

        $array3 = [1, 2, 3, 4, 5];
        array_pop($array3);
        echo "<p>Array após remover o último elemento: " . implode(", ", $array3) . "</p>";

        $array4 = [1, 2, 3, 4, 5];
        array_shift($array4);
        echo "<p>Array após remover o primeiro elemento: " . implode(", ", $array4) . "</p>";

        $array5 = ['a' => 1, 'b' => 2, 'c' => 3];
        if (array_key_exists('b', $array5)) {
            echo "<p>A chave 'b' existe no array.</p>";
        } else {
            echo "<p>A chave 'b' não existe no array.</p>";
        }

        $array6 = [1, 2, 3, 4, 5];
        if (in_array(3, $array6)) {
            echo "<p>O valor 3 existe no array.</p>";
        } else {
            echo "<p>O valor 3 não existe no array.</p>";
        }

        $array7a = [1, 2, 3];
        $array7b = [4, 5, 6];
        $array7c = array_merge($array7a, $array7b);
        echo "<p>Array após mesclar: " . implode(", ", $array7c) . "</p>";

        $array8 = ['a' => 1, 'b' => 2, 'c' => 3];
        $chaves = array_keys($array8);
        echo "<p>As chaves do array são: " . implode(", ", $chaves) . "</p>";

        $array9 = ['a' => 1, 'b' => 2, 'c' => 3];
        $valores = array_values($array9);
        echo "<p>Os valores do array são: " . implode(", ", $valores) . "</p>";

        ?>
    </div>

</body>
</html>