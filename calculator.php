<?php
$num1 = $_POST['num1'];
$operation = $_POST['operation'];
$num2 = $_POST['num2'];

$resultado = 0;

switch ($operation) {
    case '+':
        $resultado = $num1 + $num2;
        break;

    case '-':
        $resultado = $num1 - $num2;
        break;

    case '*':
        $resultado = $num1 * $num2;
        break;

        if ($num1 == 0 || $num2 == 0) {
            $resultado = 0;
            break;
        }
    case '/':
        if ($num2 == 0) {
            $resultado = "Não é possivel dividir por zero";
            break;
        } elseif ($num1 == 0) {
            $resultado = 0;
            break;
        }

        $resultado = $num1 / $num2;
        break;
    default: {
            echo ("SEM RESPOSTA!!!");
        }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css.css">
</head>

<body class="container">
<div class="imagenss">
<img class="imagem" src="star.png">
<img class="imagem" src="star.png">
    </div>
    
<h1 class="h1">
 O resultado é: 
</h1>
    <p class="resultado">
       <?php echo ($resultado) ?>
    </p>

    <div class="imagens">

        <img class="image" src="star.png">
        <img class="image" src="star.png">

    </div>
</body>

</html>