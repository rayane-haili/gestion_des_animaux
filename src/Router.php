<?php
include_once 'view/View.php';
include_once 'control/Controller.php';
class Router {
    public function main() {
        $view = new View();
        $controller = new Controller($view);
        $controller->showInformation("albert");
        $view->render();
    }
}