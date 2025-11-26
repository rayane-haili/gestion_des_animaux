<?php
include_once 'AnimalStorage.php';

class AnimalStorageMySQL implements AnimalStorage {
    private $pdo;

    public function __construct($pdo){
        $this->pdo = $pdo;
        
    }

    public function read($id){
        throw new Exception("not yet implemented");
    }
    public function readAll(){
        $requete = "SELECT * FROM animals;";
        if($this->pdo != null){
            $resultat = $this->pdo->query($requete);
            $donnees =  $resultat->fetchAll(PDO::FETCH_OBJ);
            $animals = [];
            foreach($donnees as $animal){
                $a = new Animal($animal->name,$animal->species,$animal->age);
                $animals[] = $a;
            }
            return $animals;
        }
        return false;
    }
    // méthode permettant de créer un animal
    public function create(Animal $a){
        throw new Exception("not yet implemented");
    } 
    // supprimer un animal dans la bd retourne true si tout s'est bien passé
    public function delete($id){
        throw new Exception("not yet implemented");
    } 
    //method qui permet de modifier un animal dans la bd si tout s'est bien passé
    public function update($id, Animal $a){
        throw new Exception("not yet implemented");
    }

    
}