<?php
const API_URL = "https://www.whenisthenextmcufilm.com/api";
#inicializacmos sesion de curl
$curlManejador = curl_init(API_URL);
//recibo resultado y no lo muestro por pantalla
curl_setopt($curlManejador, CURLOPT_RETURNTRANSFER, true);
//ejecutar peticion y guardar resultado
$result = curl_exec($curlManejador);
//transformo a json y poniendo true lo transforma en array asociativo
$data = json_decode($result, true);



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prox Pelicua de marvel</title>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>

<body>
    <main>
        <div class="card">
            <h1>Proxima pelicula de marvel</h1>
            <h2><?= $data["title"] ?></h2>
            <section>
                <img src="<?= $data["poster_url"] ?>" alt="Poster" width="300">
            </section>
            <hgroup>
                <p>Fecha de estreno de "<?= $data["title"] ?>": <strong><?= $data["release_date"] ?></strong></p>
                <p> <?= $data["overview"] ?></p>
            </hgroup>

        </div>
        <div class="card">
            <p>La siguiente es:<strong> <?= $data["following_production"]["title"] ?></strong> que se estrena en <?= $data["following_production"]["days_until"] ?> dias</p>
            <section>
                <img src="<?= $data["following_production"]["poster_url"] ?>" alt="Poster" width="300">
            </section>
            <hgroup>
                <p>Fecha de estreno de "<?= $data["following_production"]["title"] ?>": <strong><?= $data["following_production"]["release_date"] ?></strong></p>
                <p> <?= $data["following_production"]["overview"] ?></p>
            </hgroup>
        </div>
    </main>
</body>

</html>

<style>
    body {
        display: flex;
        justify-content: center;
    }

    main {
        max-width: 700px;
        display: flex;
        flex-direction: column;
        align-items: center;

    }

    .card {
        max-width: 30rem;
    }

    section {
        display: flex;
        justify-content: center;
    }

    hgroup {
        display: flex;
        justify-content: center;
        flex-direction: column;
    }
</style>