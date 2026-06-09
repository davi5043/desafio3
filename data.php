<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Date</title>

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
            width: 550px;
            text-align: center;
        }

        header {
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
        }

        p {
            margin: 12px 0;
            color: #555;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <div class="container">
        <header>
            <h1>Funções de Data</h1>
        </header>

        <?php

        $data = new DateTime();
        echo "<p>Data e hora atuais: " . $data->format('Y-m-d H:i:s') . "</p>";

        $data2 = new DateTime('2024-01-01');
        echo "<p>Data formatada: " . $data2->format('d/m/Y') . "</p>";

        $data3 = new DateTime('2024-01-01');
        $data3->modify('+1 month');
        echo "<p>Data após adicionar 1 mês: " . $data3->format('Y-m-d') . "</p>";

        $data4 = new DateTime('2024-01-01');
        $data5 = new DateTime('2024-02-01');
        $intervalo = $data4->diff($data5);
        echo "<p>Diferença entre as datas: " . $intervalo->days . " dias</p>";

        $data6 = DateTime::createFromFormat('d/m/Y', '01/01/2024');
        echo "<p>Data criada a partir do formato: " . $data6->format('Y-m-d') . "</p>";

        ?>
    </div>

</body>
</html>