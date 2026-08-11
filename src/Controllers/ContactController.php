<?php
class ContactController extends Controller {
    public function index() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $msgModel = $this->model('ContactMessage');
            $msgModel->save([
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'message' => $_POST['message'] ?? ''
            ]);
            $data = ['title' => 'Contact Us', 'success' => 'Your message has been sent successfully!'];
            $this->view('contact', $data);
            return;
        }

        $data = ['title' => 'Contact Us'];
        $this->view('contact', $data);
    }
}
