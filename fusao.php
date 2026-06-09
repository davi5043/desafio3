<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fusão de Arquivos</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background-color: #f4f4f4;
            padding: 40px;
        }

        header{
            text-align: center;
            margin-bottom: 30px;
        }

        header h1{
            color: #2c3e50;
            font-size: 2.5rem;
        }

        .container{
            max-width: 800px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .relatorio{
            font-size: 18px;
            line-height: 1.8;
            color: #333;
        }
    </style>
</head>
<body>

<header>
    <h1>Fusão de Arquivos</h1>
</header>

<div class="container">

<?php

$dados = [
    'nome'    => '   josé da silva   ',
    'email'   => 'JOSE.SILVA@EMAIL.COM',
    'nasc'    => '15/05/1990',
    'compras' => '120.50,80.00,15.75,250.00,99.90'
];

$nome = trim($dados['nome']);
$nome = strtolower($nome);
$email = strtolower($dados['email']);

$partesNome = explode(' ', $nome);

for ($i = 0; $i < count($partesNome); $i++) {
    $partesNome[$i] = ucfirst($partesNome[$i]);
}

$nome = implode(' ', $partesNome);

$tamanhoNome = strlen($nome);

$posicao = strpos($email, '@');
$dominio = substr($email, $posicao + 1);

$dataNascimento = DateTime::createFromFormat(
    'd/m/Y',
    $dados['nasc']
);

$hoje = new DateTime();
$idade = $hoje->diff($dataNascimento)->y;


$compras = explode(',', $dados['compras']);

$totalCompras = count($compras);

$soma = 0;

foreach ($compras as $valor) {
    if (is_numeric($valor)) {
        $soma += $valor;
    }
}

$media = round($soma / $totalCompras, 2);

$maiorCompra = max($compras);
$menorCompra = min($compras);

$relatorio = sprintf(
"Nome: %s
E-mail: %s
Domínio: %s
Quantidade de letras no nome: %d
Idade: %d anos

Total de compras: %d
Valor total: R$ %s
Média por compra: R$ %s
Maior compra: R$ %s
Menor compra: R$ %s",
$nome,
$email,
$dominio,
$tamanhoNome,
$idade,
$totalCompras,
number_format($soma, 2, ',', '.'),
number_format($media, 2, ',', '.'),
number_format($maiorCompra, 2, ',', '.'),
number_format($menorCompra, 2, ',', '.')
);

echo "<div class='relatorio'>";
echo nl2br($relatorio);
echo "</div>";

?>

</div>

</body>
</html>