<?php
require_once __DIR__ . '/controllerbrani.php';

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

$controllerBrani = new ControllerBrani();

// Routing semplice
switch($method) {
    case 'GET':
        // Logica per elenco o dettaglio
        if(isset($_GET['id'])){
            $controllerBrani->read($_GET['id']);
        }else{
            $controllerBrani->readAll();
        }
        break;
    case 'POST':
        // Logica per creazione
        break;
    default:
        http_response_code(405);
        echo json_encode(["error" => "Metodo non disponible."]);
        break;
}
