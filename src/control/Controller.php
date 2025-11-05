<?php
include_once "model/AnimalBuilder.php";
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
        $archive = array(AnimalBuilder::NAME_REF=>"",AnimalBuilder::SPECIES_REF=>"",AnimalBuilder::AGE_REF=>"");
        $this->view->prepareAnimalCreationPage(new AnimalBuilder($archive));
        
    }

    public function saveNewAnimal(array $data){
        $animal = new AnimalBuilder($data);
        if($animal->isValid()){
             $this->view->prepareAnimalCreationPage($animal);
             $buildAnimal = $animal->createAnimal();
             $id = $this->storage->create($buildAnimal);
             $this->view->displayAnimalCreationSuccess($id);

        } else {
             $this->view->prepareAnimalCreationPage($animal);
        }
        
        
        
    }



}