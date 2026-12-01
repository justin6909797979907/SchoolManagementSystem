<?php
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['user_flash'] ?? null;
unset($_SESSION['user_flash']);

function userEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<main class="main-content">
    <div class="container-fluid px-4">

        <h1 class="h3 mb-2 text-gray-800">User Management</h1>
        <p class="mb-4">Manage system accounts and access roles.</p>

        <?php if ($flash): ?>
            <div class="alert alert-<?= userEscape($flash['type']) ?> alert-dismissible fade show">
                <?= userEscape($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4 shadow-sm border-0 border-top border-4 border-secondary shadow-lg p-3">

            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-users me-1"></i>
                    User Accounts
                </div>

                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/users/create"
                        class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>
                        Create New
                    </a>
                </div>
            </div>

            <div class="card-body">

                <table id="usersTable"
                    class="table table-striped table-bordered align-middle"
                    style="width:100%">

                    <thead>
                        <tr>
                            <!-- <th>ID</th> -->
                            <th>Employee ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($users)): ?>

                            <?php foreach ($users as $user): ?>

                                <tr>
                                    <!-- <td>
                                        <?= (int) $user['id'] ?>
                                    </td> -->

                                    <td>
                                        <?= userEscape($user['employee_id'] ?: 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= userEscape($user['full_name']) ?>
                                    </td>

                                    <td>
                                        <?= userEscape($user['username']) ?>
                                    </td>

                                    <td>
                                        <?= userEscape($user['email']) ?>
                                    </td>

                                    <td>
                                        <?php if ($user['role'] === 'administrator'): ?>
                                            <span class="badge bg-primary">
                                                Administrator
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                Regular User
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ((int) $user['is_active'] === 1): ?>
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                Inactive
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= userEscape($user['last_login'] ?: 'Never') ?>
                                    </td>

                                    <td>
                                        <div class="dropdown">

                                            <button
                                                class="btn btn-secondary btn-sm dropdown-toggle"
                                                type="button"
                                                data-bs-toggle="dropdown">
                                                Action
                                            </button>

                                            <ul class="dropdown-menu">

                                                <!-- EDIT -->
                                                <li>
                                                    <a href="<?= BASE_URL ?>/users/edit/<?= (int) $user['id'] ?>"
                                                        class="dropdown-item">
                                                        <i class="fas fa-edit me-2"></i>
                                                        Edit
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <?php if ((int) $user['is_active'] === 1): ?>

                                                    <!-- DEACTIVATE -->
                                                    <li>
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/users/deactivate/<?= (int) $user['id'] ?>"
                                                            onsubmit="return confirm('Are you sure you want to deactivate this account?');">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= userEscape($csrfToken) ?>">

                                                            <button type="submit"
                                                                class="dropdown-item text-warning">
                                                                <i class="fas fa-user-slash me-2"></i>
                                                                Deactivate
                                                            </button>

                                                        </form>
                                                    </li>

                                                <?php else: ?>

                                                    <!-- ACTIVATE -->
                                                    <li>
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/users/activate/<?= (int) $user['id'] ?>"
                                                            onsubmit="return confirm('Are you sure you want to activate this account?');">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= userEscape($csrfToken) ?>">

                                                            <button type="submit"
                                                                class="dropdown-item text-success">
                                                                <i class="fas fa-user-check me-2"></i>
                                                                Activate
                                                            </button>

                                                        </form>
                                                    </li>

                                                <?php endif; ?>

                                                <?php if ((int) $user['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>

                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>

                                                    <!-- DELETE -->
                                                    <li>
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/users/delete/<?= (int) $user['id'] ?>"
                                                            onsubmit="return confirm('Permanently delete this user account? This action cannot be undone.');">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= userEscape($csrfToken) ?>">

                                                            <button type="submit"
                                                                class="dropdown-item text-danger">
                                                                <i class="fas fa-trash me-2"></i>
                                                                Delete
                                                            </button>

                                                        </form>
                                                    </li>

                                                <?php endif; ?>

                                            </ul>
                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 20, 30, 40],
            order: [
                [0, 'desc']
            ]
        });
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
