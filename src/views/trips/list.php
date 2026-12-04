<?php ob_start(); ?>
    <h1>Tous les voyages</h1>

    <div class="grid">
        <!-- Voyage 1 -->
        <?php foreach ($tripList as $index => $trip) {
            renderTemplate("trips/tripCard", ['trip' => $trip]);
        } ?>
    </div>
<?php
renderTemplate('layout', [
	'title' => 'Liste des voyages',
	'content' => ob_get_clean(),
]);
?>

