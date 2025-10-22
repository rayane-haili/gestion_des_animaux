<?php
include_once "model/Animal.php";
class Controller {
    private $view;
    private $animalsTab;

    public function __construct($view){
        $this->view = $view;
        $this->animalsTab = array('medor' => new Animal("Médor","chien",5),'felix' => new Animal("Félix","chat",7),'denver' => new Animal("denver","dinosaure",700),);
    }
    public function showInformation($id) {
        if(key_exists($id,$this->animalsTab)){
            $animal = $this->animalsTab[$id];
            $this->view->prepareAnimalPage($animal);

        } else {
            $this->view->prepareUnknownAnimalPage();
        }
    }

    public function showHomePage(){
        $this->view->InitPage();
    }

    public function showList() {
        $this->view->prepareListPage($this->animalsTab);
    }

}