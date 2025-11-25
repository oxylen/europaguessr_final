<?php
include "env.php";
include "utils/bdd.php";
include "model/country.php";

$countries = findCountries();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="public\style.css">
    <!--FONTS-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <!--HEADER///////////////////////////////////////////////////-->
    <?php include "navbar.php"; ?>

    <!--MAIN/////////////////////////////////////////////////////-->
    <main class="mainAccueil">
        <section>
            <article>
                <h2>BIENVENUE</h2>
                <p>Progressez facilement en Europe sur Geoguessr grâce à EUROPAGUESSR, le site où vous pourrez trouver tous les indices importants pour reconnaître chaque pays Européen, plusieurs cartes très explicites, ainsi qu’un système de filtrage interactif qui vous permettra de vous entraîner et vous localiser efficacement sur le jeu !</p>
            </article>
            <img src="public\img\mapEurope.png" alt="Carte de l'Europe">
        </section>
        <section>
            <h1>LISTE DES PAYS</h1>
            <div>
                <?php foreach ($countries as $country): ?>
                    <img src="public\img\flags\<?= $country["drapeau"] ?>.png" alt="Drapeau <?= $country["nom"] ?>">
                    <p><a href="<?= $country["nom"] ?>.php"><?= $country["nom"] ?></a></p>
                    <p><?= $country["domaine"] ?></p>
                <?php endforeach ?>
            </div>
        </section>
    </main>

    <!--FOOTER///////////////////////////////////////////////-->
    <?php include "footer.php"; ?>
</body>

</html>