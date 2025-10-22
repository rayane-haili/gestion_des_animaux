<?php

class Controller {
    private $view;
    private $animalsTab;

    public function __construct($view){
        $this->view = $view;
        $this->animalsTab = array('medor' => array('Médor', 'chien'),'felix' => array('Félix', 'chat'),'denver' => array('Denver', 'dinosaure'),);
    }
    public function showInformation($id) {
        if(key_exists($id,$this->animalsTab)){
            $animal = $this->animalsTab[$id];
            $name = $animal[0];
            $species = $animal[1];
            $this->view->prepareAnimalPage($name,$species);

        } else {
            $this->view->prepareUnknownAnimalPage();
        }
    }

    public function showHomePage(){
        $this->view->InitPage();
    }

}