<?php ob_start() ?>

    <div class="trip-card">
        <div class="trip-header">
            <h1><?= $trip->getTitle() ?></h1>
            <div class="trip-meta">
                <?php $season = $trip->getSeason(); ?>
                <span class="badge <?= $season ?>"><?= $season == "ete" ? "Été" : ucfirst($season) ?></span>
                <span><i class="fa-solid fa-wallet"></i> Budget estimé : <strong><?= $trip->getBudget() ?> €</strong></span>
            </div>
        </div>

        <div class="section">
            <h2>Description</h2>
            <p class="description"><?= $trip->getDescription() ?></p>
        </div>

        <div class="section">
            <h2>Étapes de l'itinéraire</h2>
            <ul class="steps-list">
                <?php foreach ($stepList as $index => $step) : ?>
                    <li>
                        <span class="step-destination"><?= $step->getDestination() ?></span>
                        <span class="step-duration"><i class="fa-regular fa-calendar"></i> <?= $step->getDuration() ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="actions">
            <a href="/" class="btn btn-secondary">← Retour</a>
            <a href="/edit?id=<?=$id?>" class="btn btn-warning">Modifier</a>
            <a href="/delete?id=<?=$id?>" class="btn btn-danger"
                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce voyage ?')"
            >Supprimer</a>
        </div>
    </div>
<?php
renderTemplate('layout', [
	'title' => 'Détail du voyage',
	'content' => ob_get_clean()
]);
?>
