<?php
include __DIR__ . '/../includes/sidebar.php';
include __DIR__ . '/../includes/header.php';

$flash = $_SESSION['user_flash'] ?? null;
unset($_SESSION['user_flash']);

function inactiveUserEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<main class="main-content">
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h1 class="h3 mb-2 text-gray-800">Inactive Users</h1>
                <p class="mb-4">Manage deactivated system accounts.</p>
            </div>

            <a href="<?= BASE_URL ?>/users" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Back to Users
            </a>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= inactiveUserEscape($flash['type']) ?> alert-dismissible fade show">
                <?= inactiveUserEscape($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card mb-4 shadow-sm border-0 border-top border-4 border-secondary p-3">

            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-user-slash me-1"></i>
                    Inactive User Accounts
                </div>

                <span class="badge bg-danger">
                    <?= count($users ?? []) ?> Inactive
                </span>
            </div>

            <div class="card-body">

                <table id="inactiveUsersTable"
                    class="table table-striped table-bordered align-middle"
                    style="width:100%">

                    <thead>
                        <tr>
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
                                    <td>
                                        <?= inactiveUserEscape($user['employee_id'] ?: 'N/A') ?>
                                    </td>

                                    <td>
                                        <?= inactiveUserEscape($user['full_name']) ?>
                                    </td>

                                    <td>
                                        <?= inactiveUserEscape($user['username']) ?>
                                    </td>

                                    <td>
                                        <?= inactiveUserEscape($user['email']) ?>
                                    </td>

                                    <td>
                                        <?php if ($user['role'] === 'administrator'): ?>
                                            <span class="badge bg-primary">Administrator</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Regular User</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-danger">Inactive</span>
                                    </td>

                                    <td>
                                        <?= inactiveUserEscape($user['last_login'] ?: 'Never') ?>
                                    </td>

                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary btn-sm dropdown-toggle"
                                                type="button"
                                                data-bs-toggle="dropdown">
                                                Action
                                            </button>

                                            <ul class="dropdown-menu">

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

                                                <li>
                                                    <form method="POST"
                                                        action="<?= BASE_URL ?>/users/activate/<?= (int) $user['id'] ?>"
                                                        onsubmit="return confirm('Are you sure you want to activate this account?');">

                                                        <input type="hidden"
                                                            name="csrf_token"
                                                            value="<?= inactiveUserEscape($csrfToken) ?>">

                                                        <button type="submit"
                                                            class="dropdown-item text-success">
                                                            <i class="fas fa-user-check me-2"></i>
                                                            Activate
                                                        </button>
                                                    </form>
                                                </li>

                                                <?php if ((int) $user['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>

                                                    <li>
                                                        <form method="POST"
                                                            action="<?= BASE_URL ?>/users/delete/<?= (int) $user['id'] ?>"
                                                            onsubmit="return confirm('Permanently delete this user account? This action cannot be undone.');">

                                                            <input type="hidden"
                                                                name="csrf_token"
                                                                value="<?= inactiveUserEscape($csrfToken) ?>">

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

                <?php if (empty($users)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-user-check fa-2x mb-2"></i>
                        <p class="mb-0">No inactive user accounts found.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#inactiveUsersTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 20, 30, 40],
            order: [
                [0, 'asc']
            ]
        });
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>