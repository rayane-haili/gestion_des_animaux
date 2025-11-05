<?php
include_once "model/Animal.php";
class Controller {
    private $view;
    private $animalsTab;
    private $storage;

    public function __construct($view,$storage){
        $this->view = $view;
        $this->storage = $storage;
    }
    public function showInformation($id) {
        if($this->storage->read($id) != null){
            
            $this->view->prepareAnimalPage($this->storage->read($id));

        } else {
            $this->view->prepareUnknownAnimalPage();
        }
    }

    public function showHomePage(){
        $this->view->InitPage();
    }

    public function showList() {
        $this->view->prepareListPage($this->storage);
    }

    public function showDebug($variable){
        $this->view->prepareDebugPage($variable);
    }

    public function createNewAnimal(){
        $archive = array("nom"=>"","espece"=>"","age"=>"");
        $error = "";
        $this->view->prepareAnimalCreationPage($archive,$error);
        
    }

    public function saveNewAnimal(array $data){
        $error = "";
        if(empty($data["nom"])){
           $error = "il manque le nom";
           $this->view->prepareAnimalCreationPage($data,$error);
        } else if(empty($data["espece"])){
            $error .= " il manque l'espèce";
            $this->view->prepareAnimalCreationPage($data,$error);
        } else if(empty($data["age"])){
            $error .= " il manque l'age";
            $this->view->prepareAnimalCreationPage($data,$error);
        } else if($data["age"] < 0){
            $error .= "l'age doit être positif";
            $this->view->prepareAnimalCreationPage($data,$error);
        } else {
            $a = new Animal($data["nom"],$data["espece"],$data["age"]);
            $this->storage->create($a);
            $this->view->prepareAnimalPage($a);
        }
        
        
    }



}