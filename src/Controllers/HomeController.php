<?php

class HomeController extends Controller {
    public function index() {
        $propertyModel = $this->model('Property');
        $featured = $propertyModel->getFeaturedActive();

        $propertyFileModel = $this->model('PropertyFile');
        foreach ($featured as &$property) {
            $fileImageUrl = $propertyFileModel->getFirstImageByPropertyId($property['id']);
            $fallbackImage = $property['image_url'] ?? null;

            if ($fileImageUrl) {
                $property['display_image_url'] = URL_ROOT . ltrim($fileImageUrl, '/');
            } elseif ($fallbackImage) {
                $property['display_image_url'] = $fallbackImage;
            } else {
                $property['display_image_url'] = 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2075&q=80';
            }
        }
        unset($property);
        
        $settingModel = $this->model('Setting');
        $bannerUrl = $settingModel->get('main_banner_url');

        $data = [
            'title' => 'Home',
            'featured' => $featured,
            'bannerUrl' => $bannerUrl
        ];

        $this->view('home', $data);
    }
}
