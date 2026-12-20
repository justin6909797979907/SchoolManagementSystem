<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php include __DIR__ . '/../../../includes/sidebar.php'; ?>
<?php include __DIR__ . '/../../../includes/header.php'; ?>

<main class="main-content">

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

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="mb-1">Inactive Fingerprint Inventory</h3>
                <p class="text-muted mb-0">
                    Inventory items that have been deactivated.
                </p>
            </div>

            <a href="<?= BASE_URL ?>/fingerprint-inventory"
                class="btn btn-secondary">

                <i class="fas fa-arrow-left me-2"></i>
                Back to Inventory

            </a>

        </div>

        <!-- INACTIVE INVENTORY CARD -->
        <div class="card mb-4 shadow-sm border-0 border-top border-4 border-secondary">

            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-box-archive me-2"></i>
                    Inactive Inventory
                </h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table id="fpInactiveInventoryTable"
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

                            <?php if (!empty($rows)): ?>

                                <?php foreach ($rows as $row): ?>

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

                                    <tr>

                                        <!-- ID -->
                                        <td>
                                            <?= (int) $row['id'] ?>
                                        </td>

                                        <!-- SERIAL NUMBER -->
                                        <td>
                                            <?= htmlspecialchars($row['serial_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <!-- IMAGE -->
                                        <td class="text-center">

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
                                                        object-fit: contain;
                                                        border-radius: 8px;
                                                        cursor: pointer;
                                                    "
                                                    onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/no-image.png';">

                                            </a>

                                        </td>

                                        <!-- ITEM NAME -->
                                        <td>
                                            <?= $safeItemName ?>
                                        </td>

                                        <!-- CATEGORY -->
                                        <td>
                                            <?= htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <!-- LABORATORY -->
                                        <td>
                                            <?= htmlspecialchars($row['laboratory'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <!-- CONDITION -->
                                        <td>

                                            <?php
                                            $status = strtolower($row['status'] ?? '');

                                            $statusClasses = [
                                                'working' => 'bg-success',
                                                'under maintenance' => 'bg-warning text-dark',
                                                'damage' => 'bg-danger',
                                                'unavailable' => 'bg-secondary'
                                            ];

                                            $statusClass = $statusClasses[$status] ?? 'bg-secondary';
                                            ?>

                                            <span class="badge <?= $statusClass ?>">
                                                <?= htmlspecialchars(ucwords($status), ENT_QUOTES, 'UTF-8') ?>
                                            </span>

                                        </td>

                                        <!-- ACTION -->
                                        <td>

                                            <div class="dropdown">

                                                <button
                                                    class="btn btn-sm btn-secondary dropdown-toggle"
                                                    type="button"
                                                    data-bs-toggle="dropdown">

                                                    Action

                                                </button>

                                                <ul class="dropdown-menu">

                                                    <!-- VIEW -->
                                                    <li>
                                                        <a
                                                            class="dropdown-item viewBtn"
                                                            href="#"
                                                            data-id="<?= (int) $row['id'] ?>">

                                                            <i class="fas fa-eye me-2"></i>
                                                            View

                                                        </a>
                                                    </li>

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>

                                                    <!-- RESTORE -->
                                                    <li>
                                                        <a
                                                            class="dropdown-item text-success"
                                                            href="<?= BASE_URL ?>/fingerprint-inventory/activate/<?= (int) $row['id'] ?>"
                                                            onclick="return confirm('Are you sure you want to activate this item?');">

                                                            <i class="fas fa-check-circle me-2"></i>
                                                            Activate

                                                        </a>
                                                    </li>

                                                </ul>

                                            </div>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">

                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <br>

                                        No inactive Fingerprint inventory items found.

                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</main>

<!-- VIEW INVENTORY MODAL -->
<?php require __DIR__ . '/fpViewInventoryModal.php'; ?>

<!-- IMAGE HOVER EFFECT -->
<style>
    .inventory-image {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .inventory-image:hover {
        transform: scale(1.08);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
</style>

<!-- DATATABLES -->
<script>
    $(document).ready(function() {

        if ($.fn.DataTable.isDataTable('#fpInactiveInventoryTable')) {
            $('#fpInactiveInventoryTable').DataTable().destroy();
        }

        $('#fpInactiveInventoryTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 20, 30, 40],
            order: [
                [0, 'desc']
            ],
            columnDefs: [{
                targets: 7,
                orderable: false,
                searchable: false
            }],
            language: {
                emptyTable: "No inactive Fingerprint inventory items found.",
                zeroRecords: "No matching inventory items found."
            },
            responsive: true
        });

    });
</script>

<!-- BASE URL -->
<script>
    const BASE_URL = "<?= BASE_URL ?>";
</script>

<script src="<?= BASE_URL ?>/js/fpInventory.js"></script>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>