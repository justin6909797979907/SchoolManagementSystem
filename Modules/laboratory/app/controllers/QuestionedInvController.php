<?php

require_once __DIR__ . '/../models/QdInventory.php';

class QuestionedInvController
{
    private $uploadDirectory;
    private $uploadPath = 'uploads/questioned_documents_inventory/';

    // Start session when needed
    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function __construct()
    {
        // Main laboratory uploads directory
        $this->uploadDirectory = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'questioned_documents_inventory'
            . DIRECTORY_SEPARATOR;

        // Create upload directory if it does not exist
        if (!is_dir($this->uploadDirectory)) {
            mkdir($this->uploadDirectory, 0755, true);
        }
    }

    // UPLOAD AND VALIDATE IMAGE
    private function uploadImage()
    {
        if (
            !isset($_FILES['item_image']) ||
            $_FILES['item_image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['item_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed.');
        }

        // Maximum size: 5MB
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Image must not exceed 5MB.');
        }

        // Verify actual image MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (
            !isset($allowedTypes[$mime]) ||
            getimagesize($file['tmp_name']) === false
        ) {
            throw new RuntimeException(
                'Only JPG, PNG, and WEBP images are allowed.'
            );
        }

        // Generate unique filename
        $filename = 'qd_' . bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mime];

        $destination = $this->uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Unable to save uploaded image.');
        }

        return $this->uploadPath . $filename;
    }

    // DELETE OLD IMAGE
    private function deleteImage($imagePath)
    {
        if (empty($imagePath)) {
            return;
        }

        $filename = basename($imagePath);

        $file = $this->uploadDirectory . $filename;

        if (is_file($file)) {
            unlink($file);
        }
    }

    // DISPLAY ACTIVE INVENTORY
    public function index()
    {
        $this->startSession();

        $inventory = new QdInventory();

        $inventories = $inventory->getAll();

        require __DIR__ . '/../views/inventories/crim-lab/questioned-lab/questioned-inventory.php';
    }

    // CREATE INVENTORY
    public function create()
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }

        $data = [
            'serial_number' => trim($_POST['serial_number'] ?? ''),
            'item_name'     => trim($_POST['item_name'] ?? ''),
            'category'      => trim($_POST['category'] ?? ''),
            'laboratory'    => 'Questioned Documents Laboratory',
            'status'        => strtolower(trim($_POST['status'] ?? ''))
        ];

        if (
            $data['serial_number'] === '' ||
            $data['item_name'] === '' ||
            $data['category'] === '' ||
            !in_array($data['status'], [
                'working',
                'under maintenance',
                'damage',
                'unavailable'
            ], true)
        ) {
            $_SESSION['error'] = 'Invalid input. Please complete all fields and select a valid condition.';

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }

        $inventory = new QdInventory();

        $imagePath = null;

        try {

            // Upload image
            $imagePath = $this->uploadImage();

            $data['image_path'] = $imagePath;

            // Save inventory
            $inventory->create($data);

            $_SESSION['success'] = 'Questioned Documents inventory item successfully added!';

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        } catch (Throwable $e) {

            // Remove uploaded image if database insertion fails
            if ($imagePath !== null) {
                $this->deleteImage($imagePath);
            }

            if ($e instanceof PDOException && $e->getCode() === '23000') {

                $_SESSION['error'] = 'That serial number already exists. Please use a unique serial number.';
            } else {

                $_SESSION['error'] = 'Unable to create inventory: ' . $e->getMessage();
            }

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }
    }

    // VIEW INVENTORY DETAILS (AJAX)
    public function view($id)
    {
        $this->startSession();

        $inventory = new QdInventory();

        $item = $inventory->getById((int) $id);

        header('Content-Type: application/json; charset=utf-8');

        if (!$item) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Inventory item not found.'
            ]);

            exit;
        }

        // Return complete item details including image_path
        echo json_encode($item);

        exit;
    }

    // UPDATE INVENTORY
    public function update()
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }

        $data = [
            'id'            => (int) ($_POST['id'] ?? 0),
            'serial_number' => trim($_POST['serial_number'] ?? ''),
            'item_name'     => trim($_POST['item_name'] ?? ''),
            'category'      => trim($_POST['category'] ?? ''),
            'laboratory'    => 'Questioned Documents Laboratory',
            'status'        => strtolower(trim($_POST['status'] ?? ''))
        ];

        if (
            $data['id'] <= 0 ||
            $data['serial_number'] === '' ||
            $data['item_name'] === '' ||
            $data['category'] === '' ||
            !in_array($data['status'], [
                'working',
                'under maintenance',
                'damage',
                'unavailable'
            ], true)
        ) {
            $_SESSION['error'] = 'Invalid input. Please check the item details.';

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }

        $inventory = new QdInventory();

        // Get existing inventory information
        $oldItem = $inventory->getById($data['id']);

        if (!$oldItem) {
            $_SESSION['error'] = 'Inventory item not found.';

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }

        $newImagePath = null;

        try {

            // Upload new image if provided
            $newImagePath = $this->uploadImage();

            // Keep old image if no new image was selected
            $data['image_path'] = $newImagePath ?? ($oldItem['image_path'] ?? null);

            // Update database
            $inventory->update($data);

            // Delete previous image only after successful update
            if (
                $newImagePath !== null &&
                !empty($oldItem['image_path'])
            ) {
                $this->deleteImage($oldItem['image_path']);
            }

            $_SESSION['success'] = 'Questioned Documents inventory item successfully updated!';

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        } catch (Throwable $e) {

            // Remove newly uploaded image if update fails
            if ($newImagePath !== null) {
                $this->deleteImage($newImagePath);
            }

            if ($e instanceof PDOException && $e->getCode() === '23000') {

                $_SESSION['error'] = 'That serial number is already assigned to another item.';
            } else {

                $_SESSION['error'] = 'Unable to update inventory: ' . $e->getMessage();
            }

            header("Location: " . BASE_URL . "/questioned-inventory");
            exit;
        }
    }

    // DISPLAY INACTIVE INVENTORY
    public function inactive()
    {
        $this->startSession();

        $inventory = new QdInventory();

        $rows = $inventory->getInactive();

        require __DIR__ . '/../views/inventories/crim-lab/questioned-lab/qdInvInactive.php';
    }

    // DEACTIVATE INVENTORY
    public function deactivate($id)
    {
        $this->startSession();

        $inventory = new QdInventory();

        if ($inventory->deactivate((int) $id)) {

            $_SESSION['success'] = 'Questioned Documents inventory item successfully deactivated!';
        } else {

            $_SESSION['error'] = 'Unable to deactivate the inventory item.';
        }

        header("Location: " . BASE_URL . "/questioned-inventory");
        exit;
    }

    // REACTIVATE INVENTORY
    public function activate($id)
    {
        $this->startSession();

        $inventory = new QdInventory();

        if ($inventory->activate((int) $id)) {

            $_SESSION['success'] = 'Questioned Documents inventory item successfully restored!';
        } else {

            $_SESSION['error'] = 'Unable to restore the inventory item.';
        }

        header("Location: " . BASE_URL . "/questioned-inventory/inactive");
        exit;
    }
}