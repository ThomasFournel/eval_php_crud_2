<?php

namespace Models;

use Exception;
use PDO;

class Step extends Database {
    private int $id;
    private int $trip_id;
    private string $destination;
    private string $duration;

    public function getID() : int {return $this->id;}
    public function getTripID() : int {return $this->trip_id;}
    public function getTrip() : Trip {return (new Trip)->findById($this->trip_id);}
    public function getDestination() : string {return $this->destination;}
    public function getDuration() : string {return $this->duration;}

    public function setTrip(int $trip_id = 0) {
        if ($trip_id <= 0) throw new Exception("Le voyage donné est invalide");
        $this->trip_id = $trip_id;
    }

    public function setDestination(string $destination = "") {
        $destination = htmlspecialchars(trim($destination));
        if ($destination == "") throw new Exception("L'étape a besoin d'une destination");
        $this->destination = $destination;
    }

    public function setDuration(string $duration = "") {
        $duration = htmlspecialchars(trim($duration));
        if ($duration == "") throw new Exception("L'étape a besoin d'une duration");
        $this->duration = $duration;
    }

    public function findAllByTripId($trip_id) {
        $queryExecute = $this->db->prepare("SELECT * FROM `steps` WHERE `trip_id` = :trip_id");
        $queryExecute->bindValue(':trip_id', $trip_id, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }

        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);
        if ($data == FALSE) return [];

        $stepList = [];
        foreach ($data as $index => $stepData) {
            $stepList[] = Step::create_from_assoc($stepData);
        }
        return $stepList;
    }

    private static function create_from_assoc($data) : Step {
        $step = new Step();
        $step->id = $data["id"];
        $step->setTrip($data["trip_id"]);
        $step->setDestination($data["destination"]);
        $step->setDuration($data["duration"]);
        return $step;
    }

    public function create() {
        $queryExecute = $this->db->prepare("INSERT INTO `steps`(`trip_id`, `destination`, `duration`) VALUES (:trip_id, :destination, :duration)");

		$queryExecute->bindValue(':trip_id', $this->trip_id, PDO::PARAM_INT);
		$queryExecute->bindValue(':destination', $this->destination, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration', $this->duration, PDO::PARAM_STR);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }

        $this->id = $this->db->lastInsertId();
    }

    public function update() {
        $queryExecute = $this->db->prepare("UPDATE `steps` SET `trip_id`=:trip_id, `destination`=:destination, `duration`=:duration, WHERE id=:id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->bindValue(':trip_id', $this->trip_id, PDO::PARAM_INT);
		$queryExecute->bindValue(':destination', $this->destination, PDO::PARAM_STR);
		$queryExecute->bindValue(':duration', $this->duration, PDO::PARAM_STR);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }
    }

    public function delete() {
        $queryExecute = $this->db->prepare("DELETE FROM `steps` WHERE id=:id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
    }

}