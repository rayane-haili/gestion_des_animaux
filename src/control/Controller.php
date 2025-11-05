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
        $this->view->prepareAnimalCreationPage();
    }

    public function saveNewAnimal(array $data){
        $a = new Animal($data["nom"],$data["espece"],$data["age"]);
        $this->storage->create($a);
        $this->view->prepareAnimalPage($a);
        //$this->view->prepareDebugPage($data);
    }



}