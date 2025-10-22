<?php
set_include_path("./src/view");
include_once 'View.php';
class Router {
    public function main() {
        $view = new View();
        $view->prepareAnimalPage("Médor", "chien");
        $view->render();
    }
}