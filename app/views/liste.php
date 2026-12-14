<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $activites */
/** @var array<int, array<string, mixed>> $beneficesMotos */
/** @var array<int, array<string, mixed>> $beneficesJours */
/** @var array<int, array<string, mixed>> $tourneesRentables */
/** @var bool $ajoutReussi */

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$money = static fn (mixed $value): string => number_format((float) $value, 0, ',', ' ') . ' Ar';
$day = static fn (string $value): string => (new DateTimeImmutable($value))->format('d/m/Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultats des tournées</title>
</head>
<body>
<main>
    <header>
        <h1>Résultats des tournées</h1>
        <a href="/tournees/nouvelle">Ajouter une tournée</a>
    </header>

    <?php if ($ajoutReussi): ?>
        <p class="success">La tournée a été enregistrée.</p>
    <?php endif; ?>

    <section>
        <h2>1. Activité journalière des motos et livreurs</h2>
        <?php if ($activites === []): ?>
            <p class="empty">Aucune tournée enregistrée.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Jour</th><th>Immatriculation</th><th>Moto</th><th>Livreur</th><th class="number">Kilomètres</th><th class="number">Recette</th><th class="number">Carburant</th></tr></thead>
                <tbody>
                <?php foreach ($activites as $row): ?>
                    <tr>
                        <td><?= $escape($day($row['jour'])) ?></td>
                        <td><?= $escape($row['immatriculation']) ?></td>
                        <td><?= $escape($row['moto']) ?></td>
                        <td><?= $escape($row['livreur']) ?></td>
                        <td class="number"><?= $escape($row['kilometres']) ?> km</td>
                        <td class="number"><?= $escape($money($row['recette'])) ?></td>
                        <td class="number"><?= $escape($money($row['carburant'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section>
        <h2>2. Bénéfice total par moto</h2>
        <table>
            <thead><tr><th>Immatriculation</th><th>Moto</th><th class="number">Recette</th><th class="number">Carburant</th><th class="number">Bénéfice</th></tr></thead>
            <tbody>
            <?php foreach ($beneficesMotos as $row): ?>
                <tr>
                    <td><?= $escape($row['immatriculation']) ?></td>
                    <td><?= $escape($row['moto']) ?></td>
                    <td class="number"><?= $escape($money($row['recette'])) ?></td>
                    <td class="number"><?= $escape($money($row['carburant'])) ?></td>
                    <td class="number"><strong><?= $escape($money($row['benefice'])) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>3. Bénéfice total par jour</h2>
        <table>
            <thead><tr><th>Jour</th><th class="number">Recette</th><th class="number">Carburant</th><th class="number">Bénéfice</th></tr></thead>
            <tbody>
            <?php foreach ($beneficesJours as $row): ?>
                <tr>
                    <td><?= $escape($day($row['jour'])) ?></td>
                    <td class="number"><?= $escape($money($row['recette'])) ?></td>
                    <td class="number"><?= $escape($money($row['carburant'])) ?></td>
                    <td class="number"><strong><?= $escape($money($row['benefice'])) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h2>4. Tournée la plus rentable de chaque jour</h2>
        <table>
            <thead><tr><th>Jour</th><th>Moto</th><th>Livreur</th><th>Trajet</th><th class="number">Bénéfice</th></tr></thead>
            <tbody>
            <?php foreach ($tourneesRentables as $row): ?>
                <tr>
                    <td><?= $escape($day($row['jour'])) ?></td>
                    <td><?= $escape($row['immatriculation']) ?></td>
                    <td><?= $escape($row['livreur']) ?></td>
                    <td><?= $escape($row['depot'] . ' → ' . $row['zone']) ?></td>
                    <td class="number"><strong><?= $escape($money($row['benefice'])) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
</body>
</html>
