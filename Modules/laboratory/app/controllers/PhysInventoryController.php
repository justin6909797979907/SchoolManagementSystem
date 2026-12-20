
<?php

require_once __DIR__ . '/../models/PhysInventory.php';

class PhysInventoryController
{
    private $uploadDirectory;
    private $uploadPath = 'uploads/physics_inventory/';

    public function __construct()
    {
        // Save images in the main laboratory uploads directory
        $this->uploadDirectory = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR
            . 'uploads'
            . DIRECTORY_SEPARATOR
            . 'physics_inventory'
            . DIRECTORY_SEPARATOR;

        if (!is_dir($this->uploadDirectory)) {
            mkdir($this->uploadDirectory, 0755, true);
        }
    }

    // Upload and validate an image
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

        // Generate a unique filename
        $filename = 'phy_' . bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mime];

        $destination = $this->uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Unable to save uploaded image.');
        }

        return $this->uploadPath . $filename;
    }

    // Delete an old image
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

    // Display active inventory
    public function index()
    {
        $inventory = new PhysInventory();
        $inventories = $inventory->getAll();

        require __DIR__ . '/../views/inventories/physics/physics-inventory.php';
    }

    // Create inventory
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }

        $data = [
            'serial_number' => trim($_POST['serial_number'] ?? ''),
            'item_name'     => trim($_POST['item_name'] ?? ''),
            'category'      => trim($_POST['category'] ?? ''),
            'laboratory'    => 'Physics Laboratory',
            'status'        => strtolower(trim($_POST['status'] ?? ''))
        ];

        // Validate input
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
            $_SESSION['error'] = 'Please complete all required fields.';

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }

        $inventory = new PhysInventory();
        $imagePath = null;

        try {
            $imagePath = $this->uploadImage();
            $data['image_path'] = $imagePath;

            $inventory->create($data);

            $_SESSION['success'] = 'Inventory successfully added!';

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        } catch (Throwable $e) {

            // Remove uploaded file if database insertion fails
            if ($imagePath !== null) {
                $this->deleteImage($imagePath);
            }

            if (
                $e instanceof PDOException &&
                $e->getCode() === '23000'
            ) {
                $_SESSION['error'] = 'That serial number already exists.';
            } else {
                error_log('Physics Inventory Create Error: ' . $e->getMessage());

                $_SESSION['error'] = 'Unable to create inventory. Please try again.';
            }

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }
    }

    // View item details
    public function view($id)
    {
        $inventory = new PhysInventory();
        $item = $inventory->getById((int) $id);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($item);
        exit;
    }

    // Update inventory
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }

        $data = [
            'id'            => (int) ($_POST['id'] ?? 0),
            'serial_number' => trim($_POST['serial_number'] ?? ''),
            'item_name'     => trim($_POST['item_name'] ?? ''),
            'category'      => trim($_POST['category'] ?? ''),
            'laboratory'    => 'Physics Laboratory',
            'status'        => strtolower(trim($_POST['status'] ?? ''))
        ];

        // Validate input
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
            $_SESSION['error'] = 'Invalid inventory information.';

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }

        $inventory = new PhysInventory();
        $oldItem = $inventory->getById($data['id']);

        if (!$oldItem) {
            $_SESSION['error'] = 'Inventory item not found.';

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }

        $newImagePath = null;

        try {
            $newImagePath = $this->uploadImage();

            // Keep the old image if no new image was selected
            $data['image_path'] = $newImagePath ?? $oldItem['image_path'];

            $inventory->update($data);

            // Delete previous image only after successful update
            if (
                $newImagePath !== null &&
                !empty($oldItem['image_path'])
            ) {
                $this->deleteImage($oldItem['image_path']);
            }

            $_SESSION['success'] = 'Inventory successfully updated!';

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        } catch (Throwable $e) {

            // Remove newly uploaded image if update fails
            if ($newImagePath !== null) {
                $this->deleteImage($newImagePath);
            }

            if (
                $e instanceof PDOException &&
                $e->getCode() === '23000'
            ) {
                $_SESSION['error'] =
                    'That serial number is already assigned to another item.';
            } else {
                error_log('Physics Inventory Update Error: ' . $e->getMessage());

                $_SESSION['error'] = 'Unable to update inventory. Please try again.';
            }

            header("Location: " . BASE_URL . "/physics-inventory");
            exit;
        }
    }

    // Display inactive inventory
    public function inactive()
    {
        $inventory = new PhysInventory();
        $rows = $inventory->getInactive();

        require __DIR__ . '/../views/inventories/physics/phyInvnactive.php';
    }

    // Deactivate item
    public function deactivate($id)
    {
        try {
            $inventory = new PhysInventory();
            $inventory->deactivate((int) $id);

            $_SESSION['success'] = 'Inventory successfully deactivated!';
        } catch (Throwable $e) {

            error_log('Physics Inventory Deactivate Error: ' . $e->getMessage());

            $_SESSION['error'] = 'Unable to deactivate inventory.';
        }

        header("Location: " . BASE_URL . "/physics-inventory");
        exit;
    }

    // Reactivate item
    public function activate($id)
    {
        try {
            $inventory = new PhysInventory();
            $inventory->activate((int) $id);

            $_SESSION['success'] = 'Inventory successfully reactivated!';
        } catch (Throwable $e) {

            error_log('Physics Inventory Activate Error: ' . $e->getMessage());

            $_SESSION['error'] = 'Unable to reactivate inventory.';
        }

        header("Location: " . BASE_URL . "/physics-inventory/inactive");
        exit;
    }
}
