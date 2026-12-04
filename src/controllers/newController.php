<?php
$data = $_POST;
$error = [];

if (!empty($_POST)) {
	$trip = new Models\Trip();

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

    $stepList = [];
    $error["stepList"] = [];

    if (isset($_POST["step_destination"]) && isset($_POST["step_duration"])) {
        $step_destination = $data["step_destination"];
        $step_duration = $data["step_duration"];
        for ($i=0; $i < sizeof($step_destination); $i++) {
            $error["stepList"][] = "";
            $step = new Models\Step();
            try {
                $step->setDestination($step_destination[$i]);
                $step->setDuration($step_duration[$i]);
            } catch (\Exception $e) {
                $error["stepList"][$i] = $e->getMessage();
            }
            $stepList[] = $step;
        }
    }

	if (sizeof($error) == 1) {
		try {
            $trip->create();
            foreach ($stepList as $index => $step) {
                $step->setTrip($trip->getID());
                $step->create();
            }
			redirectTo('/');
		} catch (\Exception $e) {
            $error['global'] = $e->getMessage();
        }
	}
}

renderView('trips/form', ['isNew' => TRUE, "data" => $data, "error" => $error]);