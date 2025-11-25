<?php
include "env.php";
include "utils/bdd.php";
include "model/country.php";

$countries = findCountries();
$circulations = findCirculations();
$plates = findPlates();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtres</title>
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
    <main class="mainFiltres">
        <section>
            <h1>FILTRES</h1>
            <div>
                <!-- sens de circulation -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Sens de circulation</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <?php $i = 1 ?> 
                        <?php foreach ($circulations as $circulation): ?>
                            <div>
                                <input type="radio" id="circulation<?php $i ?>" name="circulation" value="<?= $circulation["sens_circulation"] ?>">
                                <label for="circulation<?php $i ?>">Roule à <?= $circulation["sens_circulation"] ?></label>
                            </div>
                            <hr>
                            <?php $i++ ?>
                        <?php endforeach ?>
                    </div>
                </div>
                <!-- plaque d'immatriculation -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Plaque d'immatriculation</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <?php $i = 1 ?> 
                        <?php foreach ($plates as $plate): ?>
                            <div>
                                <input type="radio" id="plaque<?php $i ?>" name="plaque" value="<?= $plate["couleur_plaque"] ?>">
                                <label for="plaque<?php $i ?>"><?= $plate["couleur_plaque"] ?></label>
                            </div>
                            <hr>
                            <?php $i++ ?>
                        <?php endforeach ?>
                    </div>
                </div>
                <!-- langue -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Langue</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <div>
                            <input type="radio" id="langue1" name="langue">
                            <label for="langue1">Anglais</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue2" name="langue">
                            <label for="langue2">Français</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue3" name="langue">
                            <label for="langue3">Allemand</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue4" name="langue">
                            <label for="langue4">Italien</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue5" name="langue">
                            <label for="langue5">Espagnol</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue6" name="langue">
                            <label for="langue6">Portugais</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue7" name="langue">
                            <label for="langue7">Néerlandais</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue8" name="langue">
                            <label for="langue8">Grec</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue9" name="langue">
                            <label for="langue9">Nordic</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue10" name="langue">
                            <label for="langue10">Nord-Est</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue11" name="langue">
                            <label for="langue11">Est</label>
                        </div>
                        <hr>
                        <div>
                            <input type="radio" id="langue12" name="langue">
                            <label for="langue12">Cyrillic</label>
                        </div>
                    </div>
                </div>
                <!-- panneau de rue -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Panneau de rue</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- panneau de ville -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Panneau de ville</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- route -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Route</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- rembarde -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Rembarde</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- panneau de signalisation -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Panneau de signalisation</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- panneau piéton -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Panneau piéton</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- chevron -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Chevron</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- délinéateur -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Délinéateur</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
                <!-- poteau -->
                <div class="accordion-item">
                    <article class="accordion-header">
                        <p>Poteau</p>
                        <img src="public/img/downarrow.png">
                    </article>
                    <div class="accordion-body">
                        <p>Contenu de la section.</p>
                    </div>
                </div>
            </div>
            <button id="resetButton">RESET</button>
        </section>
        <section>
            <h2>Pays possibles</h2>
            <div>
                <?php foreach ($countries as $country): ?>
                    <div class="pays">
                        <img src="public\img\flags\<?= $country["drapeau"] ?>.png" alt="Drapeau <?= $country["nom"] ?>">
                        <p><?= $country["nom"] ?></p>
                        <p><?= $country["domaine"] ?></p>
                        <p class="hiddenText hiddenCirculation"><?= $country["sens_circulation"] ?></p>
                        <p class="hiddenText hiddenPlate"><?= $country["plaques"] ?></p>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
    </main>

    <!--FOOTER///////////////////////////////////////////////-->
    <?php include "footer.php"; ?>

    <script src="public\script.js"></script>
</body>

</html>

