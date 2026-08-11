<?php

class ListingsController extends Controller {
    public function index() {
        $propertyModel = $this->model('Property');
        
        $filters = [];
        if (isset($_GET['city'])) $filters['city'] = $_GET['city'];
        if (isset($_GET['type'])) $filters['type'] = $_GET['type'];

        $properties = $propertyModel->getAllActive($filters);

        $data = [
            'title' => 'Property Listings',
            'properties' => $properties
        ];

        $this->view('listings', $data);
    }

    public function detail($id = null) {
        if (!$id) {
            header('Location: ' . URL_ROOT . 'listings');
            exit;
        }

        $propertyModel = $this->model('Property');
        $propertyFileModel = $this->model('PropertyFile');
        
        $property = $propertyModel->getById($id);

        if (!$property) {
            die("Property not found");
        }

        $files = $propertyFileModel->getByPropertyId($id);

        $data = [
            'title' => $property['title'],
            'property' => $property,
            'files' => $files
        ];

        $this->view('property-detail', $data);
    }
}
