<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = __DIR__ . '/Controller/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $controllerObject = new $controllerName();

        if (method_exists($controllerObject, $action)) {
            $id = $_GET['id'] ?? null;
            $id ? $controllerObject->$action($id) : $controllerObject->$action();
        } else {
            echo "Không tìm thấy action '$action'";
        }
    } else {
        echo "Không tìm thấy class '$controllerName'";
    }
} else {
    echo "Không tìm thấy controller '$controllerName'";
}
