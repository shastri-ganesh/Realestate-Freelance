<?php

class Controller {
    // Load model
    public function model($model) {
        require_once APP_ROOT . '/src/Models/' . $model . '.php';
        return new $model();
    }

    // Load view
    public function view($view, $data = []) {
        if (file_exists(APP_ROOT . '/src/Views/' . $view . '.php')) {
            require_once APP_ROOT . '/src/Views/' . $view . '.php';
        } else {
            die("View does not exist.");
        }
    }
}
