<?php

function findCirculations(): array {
    try {
        $request = "SELECT c.sens_circulation 
                    FROM circulations AS c";
        
        $req = connectBDD()->prepare($request);
        
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        throw new Exception($e->getMessage());
    }
}

function findPlates(): array {
    try {
        $request = "SELECT p.couleur_plaque 
                    FROM plaques AS p";
        
        $req = connectBDD()->prepare($request);
        
        $req->execute();
        
        return $req->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        throw new Exception($e->getMessage());
    }
}

///////////////////////////////////////////////////

function findCountries(): array {
    try {
        $request = "SELECT p.nom, p.drapeau, p.domaine, c.sens_circulation, 
                        GROUP_CONCAT(pl.couleur_plaque SEPARATOR ', ') AS plaques
                    FROM pays AS p
                    INNER JOIN circulations AS c ON p.id_circulation = c.id_circulation
                    INNER JOIN pays_plaques AS pp ON p.id_pays = pp.id_pays
                    INNER JOIN plaques AS pl ON pp.id_plaque = pl.id_plaque 
                    GROUP BY p.id_pays
                    ORDER BY p.nom";

        $req = connectBDD()->prepare($request);

        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        throw new Exception($e->getMessage());
    }
}