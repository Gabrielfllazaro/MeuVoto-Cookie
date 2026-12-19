
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="votacao.css">
    <title>Enquete - Melhor clube de SP</title>
</head>

<body>

    <h2>Qual o melhor clube de São Paulo?</h2>

    <form action="result.php" method="GET">

        <label>
            <input type="radio" name="voto" value="Corinthians" required>
            Corinthians
        </label><br>

        <label>
            <input type="radio" name="voto" value="Palmeiras">
            Palmeiras
        </label><br>

        <label>
            <input type="radio" name="voto" value="Santos">
            Santos
        </label><br>

        <label>
            <input type="radio" name="voto" value="São Paulo">
            São Paulo
        </label><br>

        <br>

        <button type="submit">Votar</button>

        <img src="assets/Corinthians.png" alt="Escudo do Corinthians">
        <img src="assets/Palmeiras.png" alt="Escudo do Palmeiras">
        <img src="assets/Santos.png" alt="Escudo do Santos">
        <img src="assets/Sao_Paulo.png" alt="Escudo do São Paulo">

    </form>

</body>
</html>
