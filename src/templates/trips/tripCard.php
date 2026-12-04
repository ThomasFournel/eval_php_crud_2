<article class="card">
    <h2><?= $trip->getTitle() ?></h2>
    <div class="card-info">
        <?php $season = $trip->getSeason(); ?>
        <span class="badge <?= $season ?>"><?= $season == "ete" ? "Été" : ucfirst($season) ?></span>
        <span><i class="fa-solid fa-wallet"></i> <?= $trip->getBudget() ?> €</span>
    </div>
    <p class="description"><?= $trip->getDescription() ?></p>
    <div class="actions">
        <a href="/details?id=<?= $trip->getID() ?>" class="btn btn-primary">Voir l'itinéraire</a>
    </div>
</article>