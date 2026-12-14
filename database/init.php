<?php

declare(strict_types=1);

// Réinitialise la base SQLite et insère les données de démonstration :
// php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/livraison.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->beginTransaction();

try {
    // Les tables enfants doivent être supprimées avant les tables référencées.
    $pdo->exec('DROP TABLE IF EXISTS tournee');
    $pdo->exec('DROP TABLE IF EXISTS panne');
    $pdo->exec('DROP TABLE IF EXISTS bareme_salaire');
    $pdo->exec('DROP TABLE IF EXISTS itineraire');
    $pdo->exec('DROP TABLE IF EXISTS zone_livraison');
    $pdo->exec('DROP TABLE IF EXISTS depot');
    $pdo->exec('DROP TABLE IF EXISTS livreur');
    $pdo->exec('DROP TABLE IF EXISTS moto');
    $pdo->exec('DROP TABLE IF EXISTS livraisons');

    $pdo->exec('CREATE TABLE moto (
        id_moto INTEGER PRIMARY KEY AUTOINCREMENT,
        immatriculation TEXT NOT NULL UNIQUE,
        marque TEXT NOT NULL,
        modele TEXT NOT NULL,
        versement_minimum INTEGER NOT NULL CHECK (versement_minimum >= 0)
    )');

    $pdo->exec('CREATE TABLE livreur (
        id_livreur INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        prenom TEXT NOT NULL,
        telephone TEXT NOT NULL UNIQUE
    )');

    $pdo->exec('CREATE TABLE depot (
        id_depot INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL UNIQUE,
        adresse TEXT NOT NULL
    )');

    $pdo->exec('CREATE TABLE zone_livraison (
        id_zone INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL UNIQUE
    )');

    // La distance correspond à la tournée complète : aller et retour au dépôt.
    $pdo->exec('CREATE TABLE itineraire (
        id_itineraire INTEGER PRIMARY KEY AUTOINCREMENT,
        id_depot INTEGER NOT NULL,
        id_zone INTEGER NOT NULL,
        distance_km REAL NOT NULL CHECK (distance_km > 0),
        FOREIGN KEY (id_depot) REFERENCES depot (id_depot),
        FOREIGN KEY (id_zone) REFERENCES zone_livraison (id_zone),
        UNIQUE (id_depot, id_zone)
    )');

    // Un nouveau barème est ajouté lors d'une modification : les anciens restent intacts.
    $pdo->exec('CREATE TABLE bareme_salaire (
        id_bareme INTEGER PRIMARY KEY AUTOINCREMENT,
        taux_inferieur REAL NOT NULL CHECK (taux_inferieur BETWEEN 0 AND 1),
        taux_superieur REAL NOT NULL CHECK (taux_superieur BETWEEN 0 AND 1),
        date_debut TEXT NOT NULL,
        date_fin TEXT,
        CHECK (date_fin IS NULL OR date_fin >= date_debut)
    )');

    $pdo->exec('CREATE TABLE panne (
        id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
        id_moto INTEGER NOT NULL,
        date_debut TEXT NOT NULL,
        date_fin TEXT NOT NULL,
        motif TEXT,
        FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
        CHECK (date_fin >= date_debut)
    )');

    $pdo->exec('CREATE TABLE tournee (
        id_tournee INTEGER PRIMARY KEY AUTOINCREMENT,
        id_moto INTEGER NOT NULL,
        id_livreur INTEGER NOT NULL,
        id_itineraire INTEGER NOT NULL,
        id_bareme INTEGER NOT NULL,
        date_heure_debut TEXT NOT NULL,
        date_heure_fin TEXT NOT NULL,
        montant_recette INTEGER NOT NULL CHECK (montant_recette >= 0),
        montant_carburant INTEGER NOT NULL CHECK (montant_carburant >= 0),
        FOREIGN KEY (id_moto) REFERENCES moto (id_moto),
        FOREIGN KEY (id_livreur) REFERENCES livreur (id_livreur),
        FOREIGN KEY (id_itineraire) REFERENCES itineraire (id_itineraire),
        FOREIGN KEY (id_bareme) REFERENCES bareme_salaire (id_bareme),
        CHECK (date_heure_fin > date_heure_debut)
    )');

    $pdo->exec('CREATE INDEX idx_tournee_date ON tournee (date_heure_debut)');
    $pdo->exec('CREATE INDEX idx_tournee_moto ON tournee (id_moto)');
    $pdo->exec('CREATE INDEX idx_tournee_livreur ON tournee (id_livreur)');
    $pdo->exec('CREATE INDEX idx_panne_moto_dates ON panne (id_moto, date_debut, date_fin)');

    $statement = $pdo->prepare(
        'INSERT INTO moto (immatriculation, marque, modele, versement_minimum)
         VALUES (?, ?, ?, ?)'
    );
    foreach ([
        ['1234 TAA', 'Honda', 'Wave', 50000],
        ['5678 TAB', 'Yamaha', 'Crypton', 40000],
        ['9012 TAC', 'Suzuki', 'Address', 45000],
        ['3456 TAD', 'Honda', 'Click', 60000],
    ] as $moto) {
        $statement->execute($moto);
    }

    $statement = $pdo->prepare(
        'INSERT INTO livreur (nom, prenom, telephone) VALUES (?, ?, ?)'
    );
    foreach ([
        ['Rakoto', 'Andry', '034 10 111 11'],
        ['Rabe', 'Mialy', '032 20 222 22'],
        ['Randria', 'Tiana', '033 30 333 33'],
        ['Razafy', 'Hery', '038 40 444 44'],
    ] as $livreur) {
        $statement->execute($livreur);
    }

    $statement = $pdo->prepare('INSERT INTO depot (nom, adresse) VALUES (?, ?)');
    foreach ([
        ['Dépôt Soarano', 'Rue Rainibetsimisaraka, Soarano'],
        ['Dépôt Andraharo', 'Route des Hydrocarbures, Andraharo'],
    ] as $depot) {
        $statement->execute($depot);
    }

    $statement = $pdo->prepare('INSERT INTO zone_livraison (nom) VALUES (?)');
    foreach ([['Analakely'], ['Ivandry'], ['67 Ha'], ['Ankorondrano']] as $zone) {
        $statement->execute($zone);
    }

    $statement = $pdo->prepare(
        'INSERT INTO itineraire (id_depot, id_zone, distance_km) VALUES (?, ?, ?)'
    );
    foreach ([
        [1, 1, 6.0],
        [1, 2, 14.0],
        [1, 3, 10.0],
        [2, 2, 9.0],
        [2, 3, 12.0],
        [2, 4, 5.0],
    ] as $itineraire) {
        $statement->execute($itineraire);
    }

    $statement = $pdo->prepare(
        'INSERT INTO bareme_salaire
            (taux_inferieur, taux_superieur, date_debut, date_fin)
         VALUES (?, ?, ?, ?)'
    );
    foreach ([
        [0.08, 0.25, '2026-01-01', '2026-12-15'],
        [0.10, 0.30, '2026-12-16', null],
    ] as $bareme) {
        $statement->execute($bareme);
    }

    $statement = $pdo->prepare(
        'INSERT INTO panne (id_moto, date_debut, date_fin, motif) VALUES (?, ?, ?, ?)'
    );
    foreach ([
        [1, '2026-11-04', '2026-11-05', 'Crevaison et changement de pneu'],
        [3, '2026-12-08', '2026-12-09', 'Problème de batterie'],
        [4, '2026-12-11', '2026-12-13', 'Révision du moteur'],
    ] as $panne) {
        $statement->execute($panne);
    }

    $statement = $pdo->prepare(
        'INSERT INTO tournee (
            id_moto,
            id_livreur,
            id_itineraire,
            id_bareme,
            date_heure_debut,
            date_heure_fin,
            montant_recette,
            montant_carburant
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ([
        [1, 1, 1, 1, '2026-12-10 07:30:00', '2026-12-10 09:00:00', 30000, 6000],
        [1, 1, 2, 1, '2026-12-10 10:00:00', '2026-12-10 13:00:00', 35000, 9000],
        [2, 2, 3, 1, '2026-12-10 08:00:00', '2026-12-10 11:00:00', 38000, 7500],
        [3, 3, 6, 1, '2026-12-10 13:30:00', '2026-12-10 15:00:00', 28000, 5000],
        [1, 4, 2, 1, '2026-12-11 07:00:00', '2026-12-11 10:00:00', 42000, 10000],
        [2, 2, 1, 1, '2026-12-11 08:00:00', '2026-12-11 09:30:00', 22000, 5000],
        [3, 3, 4, 1, '2026-12-11 10:00:00', '2026-12-11 12:30:00', 50000, 8000],
        [1, 1, 3, 2, '2026-12-16 07:30:00', '2026-12-16 10:00:00', 55000, 8500],
        [2, 2, 4, 2, '2026-12-16 08:00:00', '2026-12-16 10:00:00', 45000, 7000],
        [3, 3, 6, 2, '2026-12-16 09:00:00', '2026-12-16 11:00:00', 32000, 5500],
        [4, 4, 5, 2, '2026-12-16 07:00:00', '2026-12-16 10:00:00', 65000, 11000],
        [4, 4, 6, 2, '2026-12-16 13:00:00', '2026-12-16 15:00:00', 25000, 4500],
    ] as $tournee) {
        $statement->execute($tournee);
    }

    $pdo->commit();
    echo 'Base créée : database/livraison.sqlite' . PHP_EOL;
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
