<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main class="main-content">
    <div class="container">

        <div class="mb-4">
            <h1 class="h3 fw-bold mb-0">Activity Logs</h1>
            <p class="text-muted small">
                Track and monitor laboratory system activities performed by users.
            </p>
        </div>

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="fs-6 mb-0 text-primary">Activity Logs</h3>

                <button class="btn btn-outline-primary btn-sm" id="csv">
                    <i class="bi bi-filetype-csv"></i> Export CSV
                </button>
            </div>

            <div class="card-body">

                <div class="row g-2 mb-3">

                    <div class="col-md-2">
                        <label class="form-label small">Per Page</label>
                        <select class="form-select form-select-sm" id="limit">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="20">20</option>
                            <option value="40">40</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small">Date Range</label>
                        <select class="form-select form-select-sm" id="range">
                            <option value="today">Today</option>
                            <option value="7days">Last 7 Days</option>
                            <option value="this_week">This Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="all">All Records</option>
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label small">Search</label>
                        <input type="text"
                            class="form-control form-control-sm"
                            placeholder="Search user, module, action..."
                            id="search">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-danger btn-sm w-100 d-none"
                            id="delete-btn">
                            <i class="bi bi-trash"></i> Delete Selected
                        </button>
                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover table-striped align-middle">

                        <thead class="table-light">
                            <tr>
                                <th width="40">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th>User</th>
                                <th>Module</th>
                                <th>Action</th>
                                <th>IP Address</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody id="activityTableBody">
                            <tr>
                                <td colspan="7" class="text-center">
                                    Loading activity logs...
                                </td>
                            </tr>
                        </tbody>

                    </table>

                </div>

                <div class="d-flex align-items-center justify-content-between">
                    <div class="fw-bold small" id="pageInfo"></div>
                    <div id="pagination" class="d-flex gap-2"></div>
                </div>

            </div>
        </div>

    </div>
</main>

<!-- VIEW ACTIVITY MODAL -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Activity Details</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">User</label>
                        <input type="text" class="form-control" id="user" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Module</label>
                        <input type="text" class="form-control" id="module" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Action</label>
                        <input type="text" class="form-control" id="action" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">IP Address</label>
                        <input type="text" class="form-control" id="ip_address" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date and Time</label>
                        <input type="text" class="form-control" id="time" readonly>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="desc"
                            rows="4" readonly></textarea>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
    console.log("Activity Logs BASE_URL:", BASE_URL);
</script>

<script src="<?= BASE_URL ?>/js/activity-logs.js"></script>

<?php include __DIR__ . '/../includes/footer.php'; ?>