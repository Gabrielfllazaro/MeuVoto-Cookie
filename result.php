
<?php

$voto = $_GET['voto'] ?? '';

if (!isset($_COOKIE['voto'])) {

    setcookie("voto", $voto, time() + (3600 * 24 * 30));

    $msg = "Obrigado por votar!";
    $detalhe = "Seu voto para " . htmlspecialchars($voto) . " foi registrado com sucesso.";
    $status = "success";

} else {

    $msg = "Você já votou!";
    $detalhe = "Seu voto anterior foi: " . htmlspecialchars($_COOKIE['voto']) . ".";
    $status = "warning";
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da votação</title>
    <link rel="stylesheet" href="result.css">
</head>

<body>

    <div class="container">

        <div class="card <?php echo $status; ?>">

            <div class="icon">
                <?php echo $status == "success" ? "✓" : "!"; ?>
            </div>

            <h1><?php echo $msg; ?></h1>

            <p><?php echo $detalhe; ?></p>

            <a href="votacao.php" class="button">Voltar à enquete</a>

        </div>

    </div>

</body>
</html>
