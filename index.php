<?php
require_once "controller/Controller.php";

$controller = new ReclamationController();

if(isset($_GET['action'])){

    if($_GET['action']=="store"){
        $controller->store();
    }

}else{
    require "view/frontoffice/addReclamation.php";
}
