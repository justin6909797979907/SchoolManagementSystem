<div class="modal fade" id="chemistryEditInventoryModal" tabindex="-1"
    aria-labelledby="chemistryEditInventoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form
                id="chemistryEditInventoryForm"
                action="<?= BASE_URL ?>/chemestry-inventory/update"
                method="POST"
                enctype="multipart/form-data">

                <!-- Hidden ID -->
                <input type="hidden" name="id" id="edit_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="chemistryEditInventoryModalLabel">
                        <i class="fas fa-edit me-2"></i>
                        Edit Chemistry Laboratory Item
                    </h5>

                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <!-- Serial Number -->
                        <div class="col-md-6">
                            <label for="edit_serial_number" class="form-label">
                                Serial Number / Asset Code
                            </label>

                            <input
                                type="text"
                                name="serial_number"
                                id="edit_serial_number"
                                class="form-control"
                                maxlength="100"
                                required>
                        </div>

                        <!-- Item Name -->
                        <div class="col-md-6">
                            <label for="edit_item_name" class="form-label">
                                Item Name
                            </label>

                            <input
                                type="text"
                                name="item_name"
                                id="edit_item_name"
                                class="form-control"
                                maxlength="150"
                                required>
                        </div>

                        <!-- Current Image -->
                        <div class="col-md-6">
                            <label class="form-label">
                                Current Equipment Image
                            </label>

                            <div class="border rounded p-3 text-center bg-light">

                                <img
                                    id="edit_item_image_preview"
                                    src="<?= BASE_URL ?>/assets/images/no-image.png"
                                    alt="Equipment Image Preview"
                                    class="img-thumbnail"
                                    style="
                                        width: 180px;
                                        height: 160px;
                                        object-fit: contain;
                                        background: white;
                                    "
                                    onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/no-image.png';">

                                <p class="text-muted small mt-2 mb-0">
                                    Current uploaded equipment image
                                </p>

                            </div>
                        </div>

                        <!-- Change Image -->
                        <div class="col-md-6">
                            <label for="edit_item_image" class="form-label">
                                Change Equipment Image
                            </label>

                            <input
                                type="file"
                                class="form-control"
                                id="edit_item_image"
                                name="item_image"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                            <small class="text-muted">
                                Accepted formats: JPG, JPEG, PNG, WEBP.
                                Maximum size: 5MB.
                            </small>

                            <!-- New Image Preview -->
                            <div class="mt-3">

                                <label class="form-label">
                                    New Image Preview
                                </label>

                                <div class="border rounded p-3 text-center bg-light">

                                    <img
                                        id="edit_new_image_preview"
                                        src=""
                                        alt="New Image Preview"
                                        class="img-thumbnail d-none"
                                        style="
                                            width: 180px;
                                            height: 160px;
                                            object-fit: contain;
                                            background: white;
                                        ">

                                    <span
                                        id="edit_no_new_image"
                                        class="text-muted small">
                                        No new image selected
                                    </span>

                                </div>

                            </div>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="edit_category" class="form-label">
                                Category
                            </label>

                            <input
                                type="text"
                                name="category"
                                id="edit_category"
                                class="form-control"
                                maxlength="100"
                                required>
                        </div>

                        <!-- Laboratory -->
                        <div class="col-md-6">
                            <label for="edit_laboratory" class="form-label">
                                Laboratory
                            </label>

                            <input
                                type="text"
                                name="laboratory"
                                id="edit_laboratory"
                                class="form-control"
                                value="Chemistry Laboratory"
                                readonly>
                        </div>

                        <!-- Condition -->
                        <div class="col-md-6">
                            <label for="edit_status" class="form-label">
                                Item Condition
                            </label>

                            <select
                                name="status"
                                id="edit_status"
                                class="form-select"
                                required>

                                <option value="" disabled>
                                    -- Select Condition --
                                </option>

                                <option value="working">Working</option>
                                <option value="under maintenance">Under Maintenance</option>
                                <option value="damage">Damage</option>
                                <option value="unavailable">Unavailable</option>

                            </select>
                        </div>

                    </div>

                    <!-- Information -->
                    <div class="alert alert-info mt-3 mb-0">

                        <i class="fas fa-info-circle me-2"></i>

                        Changing the condition to <strong>Damage</strong>
                        should make this item appear in the Damage module
                        once the model and controller use the new status.

                        <hr>

                        <small>
                            If you do not select a new image, the existing
                            equipment image will be retained.
                        </small>

                    </div>

                </div>

                <!-- Footer -->
                <div class="modal-footer">

                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-1"></i>
                        Update Item
                    </button>

                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>