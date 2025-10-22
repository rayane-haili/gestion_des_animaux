<?php

class View {
    private $title;
    private $content;
    public function __construct($title ="", $content=""){
        $this->title = $title;
        $this->content = $content;
       
    }

    public function getTitle(){
        return $this->title;
    }

    public function getContent(){
        return $this->content;
    }

    public function render() {
       $title = $this->title;
       $content = $this->content;
       include_once 'squelette.php';
    }

    public function prepareTestPage(){
        $this->title = "Page Test";
        $this->content = 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. 
                          Lorem Ipsum has been the industry 
                          standard dummy text ever since the 1500s, 
                          when an unknown printer took a galley of type and scrambled it to 
                          make a type specimen book. It has survived not only five centuries, 
                          but also the leap into electronic typesetting, remaining essentially unchanged.
                          It was popularised in the 1960s with the release of Letraset sheets containing 
                          Lorem Ipsum passages, and more recently with desktop publishing software like Aldus 
                          PageMaker including versions of Lorem Ipsum';
        
    }

    public function prepareAnimalPage($animal){
        $this->title = ("Page sur " . $animal->getName());
        $this->content = ($animal->getName() . " est un animal de l'espèce  " . $animal->getSpecies() . " agé de  " . $animal->getAge() ." ans.");
    }

    public function prepareUnknownAnimalPage(){
        $this->title = "Inconnu";
        $this->content = "Animal inconnu";


    }

    public function InitPage(){
        $this->title = "Page des animaux";
        $this->content = "Entrer le nom de l'animal dans l'url";
    }
}