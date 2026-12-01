<!-- edit user modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form method="POST" id="editUserForm">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit User Account
                    </h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="csrf_token"
                        value="<?= userEscape($csrfToken) ?>">

                    <input type="hidden" name="id" id="edit_user_id">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Employee ID</label>
                            <input type="text" name="employee_id"
                                id="edit_employee_id"
                                class="form-control" maxlength="50">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name"
                                id="edit_full_name"
                                class="form-control" required
                                maxlength="150">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username"
                                id="edit_username"
                                class="form-control" required
                                maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                id="edit_email"
                                class="form-control" required
                                maxlength="150">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password"
                                id="edit_password"
                                class="form-control"
                                minlength="8"
                                placeholder="Leave blank to keep current password">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password"
                                id="edit_confirm_password"
                                class="form-control"
                                placeholder="Confirm new password">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">User Role</label>
                            <select name="role" id="edit_role"
                                class="form-select" required>
                                <option value="administrator">Administrator</option>
                                <option value="regular_user">Regular User</option>
                            </select>
                        </div>

                    </div>

                    <small class="text-muted d-block mt-3">
                        Leave both password fields blank if you do not want
                        to change the user's password.
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>