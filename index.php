<?php
require_once "config/database.php";
require_once "controllers/ProdutoController.php";

$database = new Database();
$db = $database->getConnection();
$controller = new ProdutoController($db);

$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit($id);
        break;
    case 'delete':
        $controller->delete($id);
        break;
    default:
        $controller->index();
        break;
}
?>
