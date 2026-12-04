<?php ob_start() ?>

<?php if (isset($error["global"])) : ?>
    <p class="alert-error"><?= $error["global"] ?></p>
<?php endif;?>

    <div class="form-card">
        <h1><?= $isNew ? "Nouveau voyage" : "Modification du voyage" ?></h1>

        <form action="#" method="POST">
            <div class="form-group">
                <?php if (isset($error["title"])) : ?>
                    <p class="alert-error"><?= $error["title"] ?></p>
                <?php endif;?>
                <label for="title">Titre du voyage <span>*</span></label>
                <input type="text" id="title" name="title" required
                    placeholder="Ex: Road trip en Islande"
                    value = "<?= isset($data["title"]) ? $data["title"] : "" ?>"
                >
            </div>

            <div class="form-group">
                <?php if (isset($error["description"])) : ?>
                    <p class="alert-error"><?= $error["description"] ?></p>
                <?php endif;?>
                <label for="description">Description <span>*</span></label>
                <textarea id="description" name="description" required
                    placeholder="Présentez l'ambiance et les points forts du voyage..."><?= isset($data["description"]) ? $data["description"] : "" ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <?php if (isset($error["season"])) : ?>
                        <p class="alert-error"><?= $error["season"] ?></p>
                    <?php endif;?>
                    <label for="season">Saison idéale <span>*</span></label>
                    <?php $season = $data["season"]; ?>
                    <select id="season" name="season" required value = "<?= $season ? $season : "" ?>">
                        <option value="">— Sélectionnez —</option>
                        <option value="printemps" <?= $season == "printemps" ? "selected" : "" ?> >Printemps</option>
                        <option value="ete" <?= $season == "ete" ? "selected" : "" ?> >Été</option>
                        <option value="automne" <?= $season == "automne" ? "selected" : "" ?> >Automne</option>
                        <option value="hiver" <?= $season == "hiver" ? "selected" : "" ?> >Hiver</option>
                    </select>
                </div>

                <div class="form-group">
                    <?php if (isset($error["budget"])) : ?>
                        <p class="alert-error"><?= $error["budget"] ?></p>
                    <?php endif;?>
                    <label for="budget">Budget estimé (€) <span>*</span></label>
                    <input type="number" id="budget" name="budget" required min="1"
                        placeholder="Ex: 1500"
                        value = "<?= isset($data["budget"]) ? $data["budget"] : 1 ?>"
                    >
                </div>
            </div>

            <h2 class="section-title">Étapes du voyage</h2>

            <div id="steps-container">
                <?php if (isset($data["step_destination"]) && isset($data["step_duration"])) :
                    $step_destination = $data["step_destination"];
                    $step_duration = $data["step_duration"];
                    for ($i=0; $i < sizeof($step_destination); $i++) :?>
                        <?php if (isset($error["stepList"]) && $error["stepList"][$i] != "") : ?>
                            <p class="alert-error"><?= $error["stepList"][$i] ?></p>
                        <?php endif;?>
                        <div class="step-item">
                            <input type="text" name="step_destination[]" required
                                placeholder="Destination (ex: Kyoto)"
                                value="<?= $step_destination[$i] ?>"
                            >
                            <input type="text" name="step_duration[]" required
                                placeholder="Durée (ex: 3 jours)"
                                value="<?= $step_duration[$i] ?>"
                            >
                            <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
                        </div>

                    <?php endfor;?>
                <?php else : ?>
                    <div class="step-item">
                        <input type="text" name="step_destination[]" placeholder="Destination (ex: Kyoto)" required>
                        <input type="text" name="step_duration[]" placeholder="Durée (ex: 3 jours)" required>
                        <button type="button" class="btn btn-danger btn-small" onclick="removeStep(this)">✕</button>
                    </div>
                <?php endif;?>
            </div>

            <button type="button" class="btn btn-success btn-small" onclick="addStep()" style="margin-top: 0.5rem;">+ Ajouter une étape</button>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="/" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
<?php
renderTemplate('layout', [
	'title' => $isNew ? "Nouveau voyage" : "Modification du voyage",
    'js' => 'trip-form',
	'content' => ob_get_clean()
]);
?>