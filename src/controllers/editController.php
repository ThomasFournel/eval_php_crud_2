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

$data = [];
$error = [];
$stepList = (new Models\Step())->findAllByTripId($id);
$newStepList = [];

if (!empty($_POST)) {
	try {
		$trip->setTitle($_POST['title']);
	} catch (\Exception $e) {
		$error['title'] = $e->getMessage();
	}

	try {
		$trip->setDescription($_POST['description']);
	} catch (\Exception $e) {
		$error['description'] = $e->getMessage();
	}

	try {
		$trip->setBudget($_POST['budget']);
	} catch (\Exception $e) {
		$error['budget'] = $e->getMessage();
	}

	try {
		$trip->setSeason($_POST['season']);
	} catch (\Exception $e) {
		$error['season'] = $e->getMessage();
	}

    $error["stepList"] = [];

    if (isset($_POST["step_destination"]) && isset($_POST["step_duration"])) {
        $step_destination = $_POST["step_destination"];
        $step_duration = $_POST["step_duration"];

		// TODO : steps update

		for ($i=0; $i < sizeof($step_destination); $i++) {
            $error["stepList"][] = "";

			if ($stepList[$i]->getDestination() === htmlspecialchars(trim($step_destination[$i]))) {
				if ($stepList[$i]->getDuration() !== $step_duration[$i]) {
					$stepList[$i]->setDuration($step_duration[$i]);
					$stepList[$i]->update();
				}
			} else {
				$stepList[$i]->delete();
				try {
					$step = new Models\Step();
					$step->setDestination($step_destination[$i]);
					$step->setDuration($step_duration[$i]);
					$newStepList[] = $step;
				} catch (\Exception $e) {
					$error["stepList"][$i] = $e->getMessage();
				}
			}

        }
    }

	if (sizeof($error) === 1) {
		try {
            $trip->update();
            foreach ($newStepList as $index => $step) {
                $step->setTrip($trip->getID());
                $step->create();
            }
			redirectTo('/');
		} catch (\Exception $e) {
            $error['global'] = $e->getMessage();
        }
	}

	$data = $_POST;
} else {
	$data['title'] = $trip->getTitle();
	$data['description'] = $trip->getDescription();
	$data['budget'] = $trip->getBudget();
	$data['season'] = $trip->getSeason();

	$data["step_destination"] = [];
	$data["step_duration"] = [];

	foreach ($stepList as $index => $step) {
		$data["step_destination"][] = $step->getDestination();
		$data["step_duration"][] = $step->getDuration();
	}
}

renderView('trips/form', ['isNew' => TRUE, "data" => $data, "error" => $error]);