<!-- createUserModal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form method="POST"
                action="<?= BASE_URL ?>/users/store"
                id="createUserForm">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>
                        Create User Account
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="csrf_token"
                        value="<?= userEscape($csrfToken) ?>">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id"
                                class="form-control"
                                maxlength="50">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                class="form-control" required
                                maxlength="150">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username"
                                class="form-control" required
                                maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control" required
                                maxlength="150">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                id="create_password"
                                class="form-control" required
                                minlength="8">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password"
                                id="create_confirm_password"
                                class="form-control" required
                                minlength="8">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">User Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="administrator">Administrator</option>
                                <option value="regular_user">Regular User</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Account
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
