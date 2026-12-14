<?php

declare(strict_types=1);

/** @var array<int, array<string, mixed>> $motos */
/** @var array<int, array<string, mixed>> $livreurs */
/** @var array<int, array<string, mixed>> $depots */
/** @var array<int, array<string, mixed>> $zones */
/** @var array<string, mixed> $formData */
/** @var string|null $error */

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$value = static fn (string $key, mixed $default = ''): string => $escape($formData[$key] ?? $default);
$isSelected = static fn (string $key, mixed $option): string =>
    isset($formData[$key]) && (string) $formData[$key] === (string) $option ? ' selected' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvelle tournée</title>
</head>
<body>
<main>
    <div class="navigation">
        <h1>Nouvelle tournée</h1>
        <a href="/resultats">Voir les résultats</a>
    </div>

    <form method="post" action="/tournees">
        <?php if ($error !== null): ?>
            <p class="error" role="alert"><?= $escape($error) ?></p>
        <?php endif; ?>

        <div class="grid">
            <label>
                Moto
                <select name="id_moto" required>
                    <option value="">Choisir une moto</option>
                    <?php foreach ($motos as $moto): ?>
                        <option value="<?= $escape($moto['id_moto']) ?>"<?= $isSelected('id_moto', $moto['id_moto']) ?>>
                            <?= $escape($moto['immatriculation'] . ' — ' . $moto['marque'] . ' ' . $moto['modele']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <br>
            <br>
            <label>
                Livreur
                <select name="id_livreur" required>
                    <option value="">Choisir un livreur</option>
                    <?php foreach ($livreurs as $livreur): ?>
                        <option value="<?= $escape($livreur['id_livreur']) ?>"<?= $isSelected('id_livreur', $livreur['id_livreur']) ?>>
                            <?= $escape($livreur['nom'] . ' ' . $livreur['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <br>
            <br>
            <label>
                Dépôt de départ
                <select name="id_depot" required>
                    <option value="">Choisir un dépôt</option>
                    <?php foreach ($depots as $depot): ?>
                        <option value="<?= $escape($depot['id_depot']) ?>"<?= $isSelected('id_depot', $depot['id_depot']) ?>>
                            <?= $escape($depot['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <br>
            <br>
            <label>
                Zone de livraison
                <select name="id_zone" required>
                    <option value="">Choisir une zone</option>
                    <?php foreach ($zones as $zone): ?>
                        <option value="<?= $escape($zone['id_zone']) ?>"<?= $isSelected('id_zone', $zone['id_zone']) ?>>
                            <?= $escape($zone['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <br>
            <br>
            <label>
                Début de la tournée
                <input type="datetime-local" name="date_heure_debut" value="<?= $value('date_heure_debut', date('Y-m-d\TH:i')) ?>" required>
            </label>
            <br>
            <br>
            <label>
                Fin de la tournée
                <input type="datetime-local" name="date_heure_fin" value="<?= $value('date_heure_fin', date('Y-m-d\TH:i', strtotime('+2 hours'))) ?>" required>
            </label>
            <br>
            <br>
            <label>
                Recette (Ar)
                <input type="number" name="montant_recette" min="0" step="1" value="<?= $value('montant_recette') ?>" placeholder="30000" required>
            </label>
            <br> 
            <br>       
            <label>
                Carburant (Ar)
                <input type="number" name="montant_carburant" min="0" step="1" value="<?= $value('montant_carburant') ?>" placeholder="5000" required>
            </label>
            <br>
            <br>
        </div>

        <button type="submit">Enregistrer la tournée</button>
    </form>
</main>
</body>
</html>
