<?php
include_once 'view/View.php';
include_once 'control/Controller.php';
include_once 'model/AnimalStorageStub.php';
class PathInfoRouter {
    public function main($storage) {
        $view = new View($this);
        $controller = new Controller($view,$storage);
        if(key_exists("PATH_INFO",$_SERVER)){
            $id = $_SERVER["PATH_INFO"];
            $offset = strlen($id)-1;
            $id = substr($id,-($offset));
            if($id === "liste"){
                $controller->showList();
            } else if($id === "debug"){
                $controller->showDebug($storage);
            } else {
                $controller->showInformation($id);
            }
            

        } else {
            $controller->showHomePage();
        }
        $view->render();
    }

    public function getAnimalURL($id){
        return $id;
    }
}