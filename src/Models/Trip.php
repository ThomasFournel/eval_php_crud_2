<?php

namespace Models;

use Exception;
use PDO;

class Trip extends Database {
    private int $id;
    private string $title;
    private string $description;
    private int $budget;
    private string $season;

    public function getID() : int {return $this->id;}
    public function getTitle() : string {return $this->title;}
    public function getDescription() : string {return $this->description;}
    public function getBudget() : int {return $this->budget;}
    public function getSeason() : string {return $this->season;}

    public function setTitle(string $title = "") {
        $title = htmlspecialchars(trim($title));
        if ($title == "") throw new Exception("Le voyage a besoin d'un titre");
        if (strlen($title) > 150) throw new Exception("Le titre du voyage ne peut pas contenir plus de 150 charactères");
        $this->title = $title;
    }

    public function setDescription(string $description = "") {
        $description = htmlspecialchars(trim($description));
        if ($description == "") throw new Exception("Le voyage a besoin d'une description");
        $this->description = $description;
    }

    public function setBudget(int $budget = 0) {
        if ($budget <= 0) throw new Exception("Le budget doit être supérieur à 0€");
        $this->budget = $budget;
        }

    public function setSeason(string $season = "") {
        $season = htmlspecialchars(trim($season));
        if (!in_array($season, ['printemps', 'ete', 'automne', 'hiver'])) throw new Exception("La saison donnée est invalide");
        $this->season = $season;
    }

    public function findAll() {
        $queryExecute = $this->db->prepare("SELECT * FROM `trips` ORDER BY `trips`.`created_at` ASC");

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }

        $data = $queryExecute->fetchAll(PDO::FETCH_ASSOC);
        if ($data == FALSE) return [];

        $tripList = [];
        foreach ($data as $index => $tripData) {
            $tripList[] = Trip::create_from_assoc($tripData);
        }
        return $tripList;
    }

    public function findById(int $id) {
        $queryExecute = $this->db->prepare("SELECT * FROM `trips` WHERE `id` = :id");
        $queryExecute->bindValue(':id', $id, PDO::PARAM_INT);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }

        $data = $queryExecute->fetch(PDO::FETCH_ASSOC);
        if ($data == FALSE) throw new Exception("Le voyage sélectionné n'existe pas");
        return Trip::create_from_assoc($data);
    }

    private static function create_from_assoc($data) : Trip {
        $trip = new Trip();
        $trip->id = $data["id"];
        $trip->setTitle($data["title"]);
        $trip->setDescription($data["description"]);
        $trip->setBudget($data["budget"]);
        $trip->setSeason($data["season"]);
        return $trip;
    }

    public function create() {
        $queryExecute = $this->db->prepare("INSERT INTO `trips`(`title`, `description`, `budget`, `season`) VALUES (:title, :description, :budget, :season)");

		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->description, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);

        if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }

        $this->id = $this->db->lastInsertId();
    }

    public function update() {
        $queryExecute = $this->db->prepare("UPDATE `trips` SET `title`=:title, `description`=:description, `budget`=:budget, `season`=:season WHERE id=:id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);
		$queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
		$queryExecute->bindValue(':description', $this->description, PDO::PARAM_STR);
		$queryExecute->bindValue(':budget', $this->budget, PDO::PARAM_INT);
		$queryExecute->bindValue(':season', $this->season, PDO::PARAM_STR);

		if (!$queryExecute->execute()) {
            throw new Exception("Erreur de connection avec la base de données");
        }
    }

    public function delete() {
        $queryExecute = $this->db->prepare("DELETE FROM `trips` WHERE id=:id");

		$queryExecute->bindValue(':id', $this->id, PDO::PARAM_INT);

		return $queryExecute->execute();
    }

}