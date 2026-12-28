<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php include __DIR__ . '/../../../includes/sidebar.php'; ?>
<?php include __DIR__ . '/../../../includes/header.php'; ?>

<main class="main-content">

    <!-- Success / Error Toast Notifications -->
    <?php
    $flashMessages = [
        'success' => $_SESSION['success'] ?? null,
        'error'   => $_SESSION['error'] ?? null
    ];

    unset($_SESSION['success'], $_SESSION['error']);
    ?>

    <?php foreach ($flashMessages as $type => $message): ?>
        <?php if (!empty($message)): ?>
            <div class="custom-toast <?= $type ?>"
                role="<?= $type === 'error' ? 'alert' : 'status' ?>">

                <div class="toast-icon">
                    <?= $type === 'success' ? '✓' : '!' ?>
                </div>

                <div class="toast-content">
                    <div class="toast-title">
                        <?= $type === 'success' ? 'Success!' : 'Something went wrong' ?>
                    </div>

                    <div class="toast-message">
                        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>

                <button type="button"
                    class="toast-close"
                    aria-label="Close notification">&times;</button>

                <div class="toast-progress"></div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="container-fluid px-4">

        <h1 class="h3 mb-2 text-gray-800">Inventory</h1>
        <p class="mb-4">Questioned Documents Laboratory</p>

        <div class="card mb-4 shadow-sm border-0 border-top border-4 border-secondary shadow-lg p-3">

            <div class="card-header d-flex justify-content-between align-items-center">

                <div>
                    <i class="fas fa-table me-1"></i>
                    Inventory Management
                </div>

                <div class="d-flex gap-2">

                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#qdAddInventoryModal">

                        <i class="fas fa-plus me-1"></i>
                        Create New
                    </button>

                    <a href="<?= BASE_URL ?>/questioned-inventory/inactive"
                        class="btn btn-secondary btn-sm">

                        <i class="fas fa-box-archive me-2"></i>
                        Inactive Items
                    </a>

                </div>
            </div>

            <div class="card-body">

                <table id="qdEquipmentTable"
                    class="table table-striped table-bordered align-middle"
                    style="width:100%">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Serial Number</th>
                            <th>Image</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Laboratory</th>
                            <th>Condition</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($inventories as $row): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars((string) $row['id']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['serial_number'] ?? '') ?>
                                </td>

                                <!-- Inventory Image -->
                                <td class="text-center">

                                    <?php
                                    $imagePath = !empty($row['image_path'])
                                        ? BASE_URL . '/' . ltrim($row['image_path'], '/')
                                        : BASE_URL . '/assets/images/no-image.png';

                                    $safeImagePath = htmlspecialchars(
                                        $imagePath,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );

                                    $safeItemName = htmlspecialchars(
                                        $row['item_name'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                    ?>

                                    <a href="<?= $safeImagePath ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Click to view full image">

                                        <img
                                            src="<?= $safeImagePath ?>"
                                            alt="<?= $safeItemName ?>"
                                            class="img-thumbnail inventory-image"
                                            style="
                                                width: 70px;
                                                height: 70px;
                                                object-fit: cover;
                                                border-radius: 8px;
                                                cursor: pointer;
                                            "
                                            onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/no-image.png';">
                                    </a>

                                </td>

                                <td>
                                    <?= htmlspecialchars($row['item_name'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['category'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['laboratory'] ?? '') ?>
                                </td>

                                <!-- Condition -->
                                <td>

                                    <?php
                                    $status = strtolower($row['status'] ?? 'working');

                                    $statusClasses = [
                                        'working' => 'success',
                                        'under maintenance' => 'warning',
                                        'damage' => 'danger',
                                        'unavailable' => 'secondary'
                                    ];

                                    $badgeClass = $statusClasses[$status] ?? 'secondary';
                                    ?>

                                    <span class="badge bg-<?= $badgeClass ?>">
                                        <?= htmlspecialchars(ucwords($status)) ?>
                                    </span>

                                </td>

                                <!-- Actions -->
                                <td>

                                    <div class="dropdown">

                                        <button
                                            class="btn btn-secondary btn-sm dropdown-toggle"
                                            type="button"
                                            data-bs-toggle="dropdown">

                                            Action
                                        </button>

                                        <ul class="dropdown-menu">

                                            <!-- View -->
                                            <li>
                                                <a href="#"
                                                    class="dropdown-item viewBtn"
                                                    data-id="<?= (int) $row['id'] ?>">

                                                    <i class="fas fa-eye me-2"></i>
                                                    View
                                                </a>
                                            </li>

                                            <!-- Edit -->
                                            <li>
                                                <a href="#"
                                                    class="dropdown-item editBtn"
                                                    data-id="<?= (int) $row['id'] ?>">

                                                    <i class="fas fa-edit me-2"></i>
                                                    Edit
                                                </a>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <!-- Deactivate -->
                                            <li>
                                                <a href="<?= BASE_URL ?>/questioned-inventory/deactivate/<?= (int) $row['id'] ?>"
                                                    class="dropdown-item text-danger"
                                                    onclick="return confirm('Are you sure you want to deactivate this item?');">

                                                    <i class="fas fa-ban me-2"></i>
                                                    Deactivate
                                                </a>
                                            </li>

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>
</main>

<!-- Questioned Documents Inventory Modals -->
<?php require __DIR__ . '/qdAddInventoryModal.php'; ?>
<?php require __DIR__ . '/qdEditInventoryModal.php'; ?>
<?php require __DIR__ . '/qdViewInventoryModal.php'; ?>

<!-- DataTables -->
<script>
    $(document).ready(function() {

        $('#qdEquipmentTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 20, 30, 40],
            order: [
                [0, 'desc']
            ]
        });

    });
</script>

<!-- Base URL -->
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>

<!-- Questioned Documents Inventory JavaScript -->
<script src="<?= BASE_URL ?>/js/qdInventory.js"></script>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>