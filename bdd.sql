CREATE DATABASE IF NOT EXISTS europaguessr CHARSET utf8mb4;

USE europaguessr;

CREATE TABLE IF NOT EXISTS circulations(
    id_circulation INT PRIMARY KEY AUTO_INCREMENT,
    sens_circulation VARCHAR(20) NOT NULL,
    image_sens_circulation VARCHAR(255)
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS plaques(
    id_plaque INT PRIMARY KEY AUTO_INCREMENT,
    couleur_plaque VARCHAR(50) NOT NULL,
    image_plaque VARCHAR(255)
)ENGINE=innoDB;

-- pays ---------------------------------------------------------------

CREATE TABLE IF NOT EXISTS pays(
    id_pays INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    drapeau VARCHAR(50) NOT NULL,
    domaine VARCHAR(3) NOT NULL,
    id_circulation INT,
    FOREIGN KEY (id_circulation) REFERENCES circulations(id_circulation)
)ENGINE=innoDB;

-- tables associatives --------------------------------------------------

CREATE TABLE IF NOT EXISTS pays_plaques(
	id_pays INT,
    id_plaque INT,
    PRIMARY KEY (id_pays, id_plaque),
    CONSTRAINT fk_pays_plaques_pays
		FOREIGN KEY (id_pays) REFERENCES pays(id_pays),
    CONSTRAINT fk_pays_plaques_plaques
		FOREIGN KEY (id_plaque) REFERENCES plaques(id_plaque)
)ENGINE=innoDB;

-- remplissage des tables ---------------------------------------------------

INSERT INTO circulations (sens_circulation)
VALUES ("droite"), ("gauche");

INSERT INTO plaques (couleur_plaque)
VALUES ("bleue à gauche"),
		("bleue à gauche et droite"),
		("jaune"),
        ("blanche"),
        ("bleue et jaune à gauche"),
        ("bleue à gauche et jaune à droite"),
        ("rougeatre"),
        ("rouge à gauche"),
        ("rouge au milieu"),
        ("bleue"),
        ("verte");

INSERT INTO pays (nom, drapeau, domaine, id_circulation)
VALUES ("Albanie", "al", ".al", 1),
		("Allemagne", "de", ".de", 1),
		("Andorre", "ad", ".ad", 1),
		("Autriche", "at", ".at", 1),
		("Belgique", "be", ".be", 1),
		("Bulgarie", "bg", ".bg", 1),
		("Croatie", "hr", ".hr", 1),
		("Danemark", "dk", ".dk", 1),
		("Espagne", "es", ".es", 1),
		("Estonie", "ee", ".ee", 1),
		("Finlande", "fi", ".fi", 1),
		("France", "fr", ".fr", 1),
		("Grèce", "gr", ".gr", 1),
		("Hongrie", "hu", ".hu", 1),
		("Irlande", "ie", ".ie", 2),
		("Islande", "is", ".is", 1),
		("Italie", "it", ".it", 1),
		("Lettonie", "lv", ".lv", 1),
		("Liechtenstein", "li", ".li", 1),
		("Lituanie", "lt", ".lt", 1),
		("Luxembourg", "lu", ".lu", 1),
		("Macédoine du Nord", "mk", ".mk", 1),
		("Malte", "mt", ".mt", 2),
		("Monaco", "mc", ".mc", 1),
		("Montenegro", "me", ".me", 1),
		("Norvège", "no", ".no", 1),
		("Pays-Bas", "nl", ".nl", 1),
		("Pologne", "pl", ".pl", 1),
		("Portugal", "pt", "pt", 1),
		("République Tchèque", "cz", ".cz", 1),
		("Roumanie", "ro", ".ro", 1),
		("Royaume-Uni", "uk", ".uk", 2),
		("Russie", "ru", ".ru", 1),
		("Saint-Marin", "sm", ".sm", 1),
		("Serbie", "rs", ".rs", 1),
		("Slovaquie", "sk", ".sk", 1),
		("Slovénie", "si", ".si", 1),
		("Suède", "se", ".se", 1),
		("Suisse", "ch", ".ch", 1),
		("Turquie", "tr", ".tr", 1),
		("Ukraine", "ua", ".ua", 1);

INSERT INTO pays_plaques (id_pays, id_plaque)
VALUES (1,2), (1,8),
		(2,1),
		(3,4),
		(4,1),
		(5,1), (5,7),
		(6,1),
		(7,1),
		(8,1), (8,3),
		(9,1),
		(10,1),
		(11,1),
		(12,1), (12,2), (12,3),
		(13,1), (13,4), (13,3),
		(14,1), (14,3),
		(15,1),
		(16,4),
		(17,2),
		(18,1),
		(19,4),
		(20,1),
		(21,3),
		(22,1), (22,9),
		(23,1),
		(24,10),
		(25,1), (25,9),
		(26,1), (26,11),
		(27,3),
		(28,1),
		(29,6),
		(30,1),
		(31,1),
		(32,1), (32,4), (32,3),
		(33,4),
		(34,10),
		(35,1), (35,11),
		(36,1),
		(37,1),
		(38,1), (38,3),
		(39,4), (39,8),
		(40,1),
		(41,5);