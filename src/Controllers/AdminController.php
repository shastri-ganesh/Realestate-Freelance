<?php
class AdminController extends Controller {
    
    private function checkAuth() {
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: ' . URL_ROOT . 'admin/login');
            exit;
        }
    }

    public function index() {
        $this->checkAuth();
        $settingModel = $this->model('Setting');
        $propertyModel = $this->model('Property');
        $agentModel = $this->model('Agent');

        $data = [
            'title' => 'Admin Dashboard',
            'propertyCount' => count($propertyModel->getAll()),
            'agentCount' => count($agentModel->getAll()),
            'pageViews' => intval($settingModel->get('page_views'))
        ];
        $this->view('admin/dashboard', $data);
    }

    public function login() {
        if (isset($_SESSION['admin_logged_in'])) {
            header('Location: ' . URL_ROOT . 'admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = $this->model('User');
            $user = $userModel->login($_POST['email'], $_POST['password']);
            if ($user) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_name'] = $user['name'];
                $_SESSION['user_id'] = $user['id'];
                header('Location: ' . URL_ROOT . 'admin');
                exit;
            } else {
                $data = ['title' => 'Admin Login', 'error' => 'Invalid credentials'];
                $this->view('admin/login', $data);
                return;
            }
        }
        $data = ['title' => 'Admin Login'];
        $this->view('admin/login', $data);
    }

    public function logout() {
        unset($_SESSION['admin_logged_in']);
        unset($_SESSION['admin_name']);
        unset($_SESSION['user_id']);
        header('Location: ' . URL_ROOT);
        exit;
    }

    public function properties($action = null, $id = null) {
        $this->checkAuth();
        $propertyModel = $this->model('Property');

        if ($action === 'create') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $newId = $propertyModel->save([
                    'title' => $_POST['title'],
                    'description' => $_POST['description'],
                    'price' => $_POST['price'],
                    'type' => $_POST['type'],
                    'status' => $_POST['status'],
                    'city' => $_POST['city'],
                    'state' => $_POST['state'],
                    'area_sqft' => $_POST['area_sqft'],
                    'bedrooms' => $_POST['bedrooms'],
                    'bathrooms' => $_POST['bathrooms'],
                    'image_url' => $_POST['image_url'],
                    'document_url' => '',
                    'map_url' => $_POST['map_url'],
                    'tag' => $_POST['tag'] ?? 'None',
                    'is_active' => $_POST['is_active'] ?? 1
                ]);
                header('Location: ' . URL_ROOT . 'admin/properties/edit/' . $newId);
                exit;
            }

            $data = [
                'title' => 'Create Property',
                'action' => 'Create',
                'form_action' => 'properties/create',
                'property' => []
            ];
            $this->view('admin/property_form', $data);
            return;
        }

        if ($action === 'edit' && $id) {
            $property = $propertyModel->getById($id);
            if (!$property) {
                die('Property not found');
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $propertyModel->update($id, [
                    'title' => $_POST['title'],
                    'description' => $_POST['description'],
                    'price' => $_POST['price'],
                    'type' => $_POST['type'],
                    'status' => $_POST['status'],
                    'city' => $_POST['city'],
                    'state' => $_POST['state'],
                    'area_sqft' => $_POST['area_sqft'],
                    'bedrooms' => $_POST['bedrooms'],
                    'bathrooms' => $_POST['bathrooms'],
                    'image_url' => $_POST['image_url'],
                    'map_url' => $_POST['map_url'],
                    'tag' => $_POST['tag'] ?? 'None',
                    'is_active' => $_POST['is_active'] ?? 1
                ]);
                header('Location: ' . URL_ROOT . 'admin/properties');
                exit;
            }

            $data = [
                'title' => 'Edit Property',
                'action' => 'Update',
                'form_action' => 'properties/edit',
                'property' => $property
            ];
            $this->view('admin/property_form', $data);
            return;
        }

        if ($action === 'view' && $id) {
            $property = $propertyModel->getById($id);
            if (!$property) {
                die('Property not found');
            }
            $propertyFileModel = $this->model('PropertyFile');
            $files = $propertyFileModel->getByPropertyId($id);

            $data = [
                'title' => 'Property Detail',
                'property' => $property,
                'files' => $files
            ];
            $this->view('admin/property_detail', $data);
            return;
        }

        // Handle Delete
        if (isset($_POST['delete_id'])) {
            $propertyModel->delete($_POST['delete_id']);
            header('Location: ' . URL_ROOT . 'admin/properties');
            exit;
        }

        // Handle Tag Update
        if (isset($_POST['update_tag_id']) && isset($_POST['tag'])) {
            $propertyModel->updateTag($_POST['update_tag_id'], $_POST['tag']);
            header('Location: ' . URL_ROOT . 'admin/properties');
            exit;
        }

        // Handle Toggle Active
        if (isset($_POST['toggle_active_id']) && isset($_POST['is_active'])) {
            $propertyModel->toggleActive($_POST['toggle_active_id'], $_POST['is_active']);
            header('Location: ' . URL_ROOT . 'admin/properties');
            exit;
        }

        $properties = $propertyModel->getAll();
        $data = [
            'title' => 'Manage Properties',
            'properties' => $properties
        ];
        $this->view('admin/properties', $data);
    }

    public function propertyFiles($property_id = null) {
        $this->checkAuth();
        if (!$property_id) {
            header('Location: ' . URL_ROOT . 'admin/properties');
            exit;
        }

        $propertyModel = $this->model('Property');
        $propertyFileModel = $this->model('PropertyFile');
        $property = $propertyModel->getById($property_id);
        
        if (!$property) {
            die("Property not found");
        }

        $uploadError = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['delete_file_id'])) {
                $propertyFileModel->delete($_POST['delete_file_id']);
                header('Location: ' . URL_ROOT . 'admin/propertyFiles/' . $property_id);
                exit;
            }

            if (!isset($_FILES['property_file']) || $_FILES['property_file']['error'] !== UPLOAD_ERR_OK) {
                $uploadError = 'Unable to upload file. Maximum upload size is 20MB and accepted file types are PDF, image, or document files.';
                if (isset($_FILES['property_file']['error'])) {
                    switch ($_FILES['property_file']['error']) {
                        case UPLOAD_ERR_INI_SIZE:
                        case UPLOAD_ERR_FORM_SIZE:
                            $uploadError = 'The uploaded file exceeds the maximum allowed size of 20MB.';
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            $uploadError = 'The uploaded file was only partially uploaded. Please try again.';
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            $uploadError = 'No file was uploaded. Please select a file to upload.';
                            break;
                        case UPLOAD_ERR_NO_TMP_DIR:
                            $uploadError = 'Missing a temporary folder on the server.';
                            break;
                        case UPLOAD_ERR_CANT_WRITE:
                            $uploadError = 'Failed to write the file to disk. Check server permissions.';
                            break;
                    }
                }
            } else {
                $targetDir = APP_ROOT . '/documents/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $filename = 'prop_' . $property_id . '_' . time() . '_' . basename($_FILES['property_file']['name']);
                $targetFile = $targetDir . $filename;
                
                if (move_uploaded_file($_FILES['property_file']['tmp_name'], $targetFile)) {
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    $type = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'avif', 'webp']) ? 'Image' : 'Document';
                    
                    $propertyFileModel->save([
                        'property_id' => $property_id,
                        'file_name' => $_POST['file_name'] ?: $filename,
                        'file_url' => '/documents/' . $filename,
                        'file_type' => $type
                    ]);
                    header('Location: ' . URL_ROOT . 'admin/propertyFiles/' . $property_id);
                    exit;
                } else {
                    $uploadError = 'Unable to move uploaded file. Please check folder permissions on the server.';
                }
            }
        }

        $files = $propertyFileModel->getByPropertyId($property_id);

        $data = [
            'title' => 'Manage Files - ' . $property['title'],
            'property' => $property,
            'files' => $files
        ];
        $this->view('admin/property_files', $data);
    }

    public function agents() {
        $this->checkAuth();
        $agentModel = $this->model('Agent');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['delete_id'])) {
                $agentModel->delete($_POST['delete_id']);
            } elseif (isset($_POST['name'], $_POST['role'], $_POST['phone'], $_POST['email'])) {
                $agentModel->save([
                    'name' => $_POST['name'],
                    'role' => $_POST['role'],
                    'phone' => $_POST['phone'],
                    'email' => $_POST['email'],
                    'image_url' => $_POST['image_url'] ?? ''
                ]);
            }
            header('Location: ' . URL_ROOT . 'admin/agents');
            exit;
        }

        $data = [
            'title' => 'Manage Agents',
            'agents' => $agentModel->getAll()
        ];
        $this->view('admin/agents', $data);
    }

    public function messages() {
        $this->checkAuth();
        $msgModel = $this->model('ContactMessage');
        $messages = $msgModel->getAll();
        
        $data = [
            'title' => 'Contact Messages',
            'messages' => $messages
        ];
        $this->view('admin/messages', $data);
    }

    public function settings() {
        $this->checkAuth();
        $settingModel = $this->model('Setting');
        $userModel = $this->model('User');
        $data = [
            'title' => 'Settings',
            'bannerUrl' => $settingModel->get('main_banner_url'),
            'settings_error' => '',
            'settings_success' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
                $targetDir = APP_ROOT . '/images/';
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

                $filename = 'banner_' . time() . '_' . basename($_FILES['banner_image']['name']);
                $targetFile = $targetDir . $filename;
                
                if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $targetFile)) {
                    $settingModel->set('main_banner_url', URL_ROOT . 'images/' . $filename);
                    $data['settings_success'] = 'Banner updated successfully.';
                } else {
                    $data['settings_error'] = 'Unable to upload banner image.';
                }
            }

            if (isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
                $currentPassword = $_POST['current_password'];
                $newPassword = $_POST['new_password'];
                $confirmPassword = $_POST['confirm_password'];

                if ($newPassword !== $confirmPassword) {
                    $data['settings_error'] = 'New password and confirmation do not match.';
                } else {
                    $userId = $_SESSION['user_id'] ?? null;
                    if ($userId) {
                        $user = $userModel->getById($userId);
                        if ($user && password_verify($currentPassword, $user['password'])) {
                            $userModel->updatePassword($userId, password_hash($newPassword, PASSWORD_DEFAULT));
                            $data['settings_success'] = 'Password updated successfully.';
                        } else {
                            $data['settings_error'] = 'Current password is incorrect.';
                        }
                    } else {
                        $data['settings_error'] = 'Unable to verify admin account.';
                    }
                }
            }
        }

        $data['bannerUrl'] = $settingModel->get('main_banner_url');
        $this->view('admin/settings', $data);
    }
}
