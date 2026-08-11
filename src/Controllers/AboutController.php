<?php
class AboutController extends Controller {
    public function index() {
        $settingModel = $this->model('Setting');
        $agentModel = $this->model('Agent');
        
        $data = [
            'title' => 'About Us',
            'stats' => $settingModel->getAll(),
            'agents' => $agentModel->getAll()
        ];
        
        $this->view('about', $data);
    }
}
