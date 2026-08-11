<?php
// Load config
require_once __DIR__ . '/config.php';

// Autoload core files
require_once APP_ROOT . '/src/Models/Database.php';
require_once APP_ROOT . '/src/Models/Model.php';
require_once APP_ROOT . '/src/Controllers/Controller.php';

// Simple Router
class Router {
    protected $currentController = 'HomeController';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Look in controllers for first value
        if (isset($url[0])) {
            $controllerName = ucwords($url[0]) . 'Controller';
            if (file_exists(APP_ROOT . '/src/Controllers/' . $controllerName . '.php')) {
                $this->currentController = $controllerName;
                unset($url[0]);
            }
        }

        // Require the controller
        require_once APP_ROOT . '/src/Controllers/' . $this->currentController . '.php';

        // Instantiate controller class
        $this->currentController = new $this->currentController;

        // Track page views for public pages only
        if ($this->currentController instanceof HomeController
            || $this->currentController instanceof ListingsController
            || $this->currentController instanceof ContactController
            || $this->currentController instanceof AboutController) {
            require_once APP_ROOT . '/src/Models/Setting.php';
            $settingModel = new Setting();
            $settingModel->increment('page_views');
        }

        // Check for second part of url (method)
        if (isset($url[1])) {
            if (method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call a callback with array of params
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        } else {
            // Fallback for PHP built-in server or missing .htaccess
            $uri = $_SERVER['REQUEST_URI'];
            $uri = trim(parse_url($uri, PHP_URL_PATH), '/');
            if (!empty($uri) && $uri !== 'index.php') {
                $url = filter_var($uri, FILTER_SANITIZE_URL);
                $url = explode('/', $url);
                return $url;
            }
        }
        return [];
    }
}

// Initialize Router
$router = new Router();
