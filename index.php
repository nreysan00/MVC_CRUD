<?php
// http://www.w3programmers.com/crud-with-php-oop-and-mvc-design-pattern/
// https://github.com/keefekwan/php_crud_mvc_oop
require_once './model/vendor/autoload.php'; // Asegúrate de que la ruta es correcta


require_once './controller/ContactsController.php';
$controller = new ContactsController();        
$action = isset($_GET['action']) ? $_GET['action'] : null;


if ($action === 'exportPdf') {
    $controller->exportPdf(); 
    exit; 
}

$controller->handleRequest();

?>
