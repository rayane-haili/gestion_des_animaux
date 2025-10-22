<?php
include_once 'view/View.php';
include_once 'control/Controller.php';
class Router {
    public function main() {
        $view = new View();
        $controller = new Controller($view);
        if(key_exists("id",$_GET)){
            $id = $_GET["id"];
            $controller->showInformation($id);

        } else {
            $controller->showHomePage();
        }
        $view->render();
    }
}