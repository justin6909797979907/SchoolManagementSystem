<div class="modal fade" id="viewUserModal" tabindex="-1"
    aria-labelledby="viewUserModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="viewUserModalLabel">
                    <i class="fas fa-user me-2"></i>
                    User Account Details
                </h5>

                <button type="button" class="btn-close btn-close-white"
                    data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Employee ID</label>
                        <input type="text" class="form-control"
                            id="view_employee_id" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control"
                            id="view_full_name" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" class="form-control"
                            id="view_username" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" class="form-control"
                            id="view_email" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Role</label>
                        <input type="text" class="form-control"
                            id="view_role" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Account Status</label>
                        <input type="text" class="form-control"
                            id="view_status" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Last Login</label>
                        <input type="text" class="form-control"
                            id="view_last_login" readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Date Created</label>
                        <input type="text" class="form-control"
                            id="view_created_at" readonly>
                    </div>

                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Close
                </button>
            </div>

        </div>
    </div>
</div>