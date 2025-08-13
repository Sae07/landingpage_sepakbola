<?php
session_start();

// Autoload
spl_autoload_register(function ($class_name) {
    $controllerFile = __DIR__ . "/../app/controllers/" . $class_name . ".php";
    if (file_exists($controllerFile)) {
        require_once $controllerFile;
    }

    $modelFile = __DIR__ . "/../models/" . $class_name . ".php";
    if (file_exists($modelFile)) {
        require_once $modelFile;
    }
});

// Redirect jika belum login
if (!isset($_SESSION['username']) && (!isset($_GET['controller']) || $_GET['controller'] !== 'auth')) {
    header('Location: index.php?controller=auth&action=login');
    exit();
}

// Controller & Action
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'LandingController';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$controllerFile = __DIR__ . "/../app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $controller = new $controllerName();

        if (method_exists($controller, $action)) {
            // Jalankan action dengan parameter jika ada
            if (isset($_GET['id'])) {
                $controller->$action($_GET['id']);
            } else {
                $controller->$action();
            }
        } else {
            echo "Error: Action '{$action}' tidak ditemukan di {$controllerName}.";
        }
    } else {
        echo "Error: Controller class '{$controllerName}' tidak ditemukan.";
    }
} else {
    echo "Error: File controller '{$controllerName}' tidak ditemukan.";
}
?>
