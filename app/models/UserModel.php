<?php

declare(strict_types=1);

namespace app\models;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use RuntimeException;

class UserModel
{
    public function __construct(private PDO $database)
    {
    }

    public function getMotos(): array
    {
        return $this->database
            ->query('SELECT id_moto, immatriculation, marque, modele FROM moto ORDER BY immatriculation')
            ->fetchAll();
    }

    public function getLivreurs(): array
    {
        return $this->database
            ->query('SELECT id_livreur, nom, prenom FROM livreur ORDER BY nom, prenom')
            ->fetchAll();
    }

    public function getDepots(): array
    {
        return $this->database
            ->query('SELECT id_depot, nom FROM depot ORDER BY nom')
            ->fetchAll();
    }

    public function getZones(): array
    {
        return $this->database
            ->query('SELECT id_zone, nom FROM zone_livraison ORDER BY nom')
            ->fetchAll();
    }

    /** @param array<string, mixed> $data */
    public function createTournee(array $data): void
    {
        $requiredFields = [
            'id_moto',
            'id_livreur',
            'id_depot',
            'id_zone',
            'date_heure_debut',
            'date_heure_fin',
            'montant_recette',
            'montant_carburant',
        ];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                throw new InvalidArgumentException('Tous les champs sont obligatoires.');
            }
        }

        $start = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', (string) $data['date_heure_debut']);
        $end = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', (string) $data['date_heure_fin']);

        if ($start === false || $end === false || $end <= $start) {
            throw new InvalidArgumentException("L'heure de fin doit être postérieure à l'heure de début.");
        }

        $recette = filter_var($data['montant_recette'], FILTER_VALIDATE_INT);
        $carburant = filter_var($data['montant_carburant'], FILTER_VALIDATE_INT);
        if ($recette === false || $carburant === false || $recette < 0 || $carburant < 0) {
            throw new InvalidArgumentException('Les montants doivent être des nombres entiers positifs.');
        }

        $routeStatement = $this->database->prepare(
            'SELECT id_itineraire
             FROM itineraire
             WHERE id_depot = :id_depot AND id_zone = :id_zone'
        );
        $routeStatement->execute([
            'id_depot' => (int) $data['id_depot'],
            'id_zone' => (int) $data['id_zone'],
        ]);
        $idItineraire = $routeStatement->fetchColumn();

        if ($idItineraire === false) {
            throw new InvalidArgumentException("Aucun itinéraire n'existe entre ce dépôt et cette zone.");
        }

        $baremeStatement = $this->database->prepare(
            'SELECT id_bareme
             FROM bareme_salaire
             WHERE date_debut <= :jour
               AND (date_fin IS NULL OR date_fin >= :jour)
             ORDER BY date_debut DESC
             LIMIT 1'
        );
        $baremeStatement->execute(['jour' => $start->format('Y-m-d')]);
        $idBareme = $baremeStatement->fetchColumn();

        if ($idBareme === false) {
            throw new RuntimeException('Aucun barème salarial ne couvre cette date.');
        }

        $breakdownStatement = $this->database->prepare(
            'SELECT COUNT(*)
             FROM panne
             WHERE id_moto = :id_moto
               AND date_debut <= :date_fin
               AND date_fin >= :date_debut'
        );
        $breakdownStatement->execute([
            'id_moto' => (int) $data['id_moto'],
            'date_debut' => $start->format('Y-m-d'),
            'date_fin' => $end->format('Y-m-d'),
        ]);

        if ((int) $breakdownStatement->fetchColumn() > 0) {
            throw new InvalidArgumentException('Cette moto est en panne pendant la période choisie.');
        }

        $overlapStatement = $this->database->prepare(
            'SELECT COUNT(*)
             FROM tournee
             WHERE (id_moto = :id_moto OR id_livreur = :id_livreur)
               AND date_heure_debut < :date_heure_fin
               AND date_heure_fin > :date_heure_debut'
        );
        $overlapStatement->execute([
            'id_moto' => (int) $data['id_moto'],
            'id_livreur' => (int) $data['id_livreur'],
            'date_heure_debut' => $start->format('Y-m-d H:i:s'),
            'date_heure_fin' => $end->format('Y-m-d H:i:s'),
        ]);

        if ((int) $overlapStatement->fetchColumn() > 0) {
            throw new InvalidArgumentException('La moto ou le livreur possède déjà une tournée sur cet horaire.');
        }

        $statement = $this->database->prepare(
            'INSERT INTO tournee (
                id_moto,
                id_livreur,
                id_itineraire,
                id_bareme,
                date_heure_debut,
                date_heure_fin,
                montant_recette,
                montant_carburant
            ) VALUES (
                :id_moto,
                :id_livreur,
                :id_itineraire,
                :id_bareme,
                :date_heure_debut,
                :date_heure_fin,
                :montant_recette,
                :montant_carburant
            )'
        );
        $statement->execute([
            'id_moto' => (int) $data['id_moto'],
            'id_livreur' => (int) $data['id_livreur'],
            'id_itineraire' => (int) $idItineraire,
            'id_bareme' => (int) $idBareme,
            'date_heure_debut' => $start->format('Y-m-d H:i:s'),
            'date_heure_fin' => $end->format('Y-m-d H:i:s'),
            'montant_recette' => $recette,
            'montant_carburant' => $carburant,
        ]);
    }

    /** Demande 1 : activité journalière par moto et livreur. */
    public function getActivitesJournalieres(): array
    {
        $sql = 'SELECT
                    date(t.date_heure_debut) AS jour,
                    m.immatriculation,
                    m.marque || " " || m.modele AS moto,
                    l.nom || " " || l.prenom AS livreur,
                    ROUND(SUM(i.distance_km), 1) AS kilometres,
                    SUM(t.montant_recette) AS recette,
                    SUM(t.montant_carburant) AS carburant
                FROM tournee t
                JOIN moto m ON m.id_moto = t.id_moto
                JOIN livreur l ON l.id_livreur = t.id_livreur
                JOIN itineraire i ON i.id_itineraire = t.id_itineraire
                GROUP BY date(t.date_heure_debut), m.id_moto, l.id_livreur
                ORDER BY jour DESC, m.immatriculation';

        return $this->database->query($sql)->fetchAll();
    }

    /** Demande 2 : bénéfice total par moto. */
    public function getBeneficesParMoto(): array
    {
        $sql = 'SELECT
                    m.immatriculation,
                    m.marque || " " || m.modele AS moto,
                    COALESCE(SUM(t.montant_recette), 0) AS recette,
                    COALESCE(SUM(t.montant_carburant), 0) AS carburant,
                    COALESCE(SUM(t.montant_recette - t.montant_carburant), 0) AS benefice
                FROM moto m
                LEFT JOIN tournee t ON t.id_moto = m.id_moto
                GROUP BY m.id_moto
                ORDER BY benefice DESC';

        return $this->database->query($sql)->fetchAll();
    }

    /** Demande 3 : bénéfice total par jour. */
    public function getBeneficesParJour(): array
    {
        $sql = 'SELECT
                    date(date_heure_debut) AS jour,
                    SUM(montant_recette) AS recette,
                    SUM(montant_carburant) AS carburant,
                    SUM(montant_recette - montant_carburant) AS benefice
                FROM tournee
                GROUP BY date(date_heure_debut)
                ORDER BY jour DESC';

        return $this->database->query($sql)->fetchAll();
    }

    /** Demande 4 : tournée la plus rentable de chaque jour. */
    public function getTourneesRentablesParJour(): array
    {
        $sql = 'WITH classement AS (
                    SELECT
                        t.id_tournee,
                        date(t.date_heure_debut) AS jour,
                        m.immatriculation,
                        l.nom || " " || l.prenom AS livreur,
                        d.nom AS depot,
                        z.nom AS zone,
                        t.montant_recette - t.montant_carburant AS benefice,
                        RANK() OVER (
                            PARTITION BY date(t.date_heure_debut)
                            ORDER BY t.montant_recette - t.montant_carburant DESC
                        ) AS position
                    FROM tournee t
                    JOIN moto m ON m.id_moto = t.id_moto
                    JOIN livreur l ON l.id_livreur = t.id_livreur
                    JOIN itineraire i ON i.id_itineraire = t.id_itineraire
                    JOIN depot d ON d.id_depot = i.id_depot
                    JOIN zone_livraison z ON z.id_zone = i.id_zone
                )
                SELECT jour, immatriculation, livreur, depot, zone, benefice
                FROM classement
                WHERE position = 1
                ORDER BY jour DESC';

        return $this->database->query($sql)->fetchAll();
    }
}
