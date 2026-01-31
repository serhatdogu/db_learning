<?php
// Load config
require_once __DIR__ . "/../config/config.php";

// Autoloader: automatically loads classes from controllers, models, core
spl_autoload_register(function ($class) {
    $paths = [
        APP_ROOT . "/controllers/",
        APP_ROOT . "/models/",
        APP_ROOT . "/core/"
    ];
    foreach ($paths as $path) {
        $file = $path . $class . ".php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "/");

if ($uri === "" || $uri === "home") {
    $controller = new HomeController();
    $controller->index();
} elseif ($uri === "users") {
    $controller = new UserController();
    $controller->index();
} elseif ($uri === "users/create" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UserController();
    $controller->create();
} elseif ($uri === "users/edit" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UserController();
    $controller->edit();
} elseif ($uri === "users/delete" && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UserController();
    $controller->delete();
} else {
    echo "404 - Page not found";
}
