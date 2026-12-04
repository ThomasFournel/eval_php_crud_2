<?php
if (!isset($_GET["id"])) {
    renderView('404');
    exit;
}
$id = $_GET["id"];
$trip;
try {
    $trip = (new Models\Trip())->findById($id);
} catch (\Exception $e) {
    renderView('404', ['error' => $e->getMessage()]);
    exit;
}

$stepList = (new Models\Step())->findAllByTripId($id);

renderView('trips/details', ['id' => $id, 'trip' => $trip, "stepList" => $stepList]);