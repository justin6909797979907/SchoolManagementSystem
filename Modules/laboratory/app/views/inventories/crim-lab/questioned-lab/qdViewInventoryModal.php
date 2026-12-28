<div class="modal fade" id="qdViewInventoryModal" tabindex="-1"
    aria-labelledby="qdViewInventoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title" id="qdViewInventoryModalLabel">
                    <i class="fas fa-eye me-2"></i>
                    View Questioned Documents Inventory
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <div class="row g-4">

                    <!-- EQUIPMENT IMAGE -->
                    <div class="col-12 text-center">

                        <label class="form-label fw-semibold">
                            Equipment Image
                        </label>

                        <div class="d-flex justify-content-center">

                            <a href="<?= BASE_URL ?>/assets/images/no-image.png"
                                id="qd_view_item_image_link"
                                target="_blank"
                                rel="noopener noreferrer"
                                title="Click to view full image">

                                <img
                                    src="<?= BASE_URL ?>/assets/images/no-image.png"
                                    id="qd_view_item_image"
                                    alt="Equipment Image"
                                    class="img-thumbnail shadow-sm"
                                    style="
                                        width: 220px;
                                        height: 220px;
                                        object-fit: contain;
                                        border-radius: 10px;
                                        cursor: pointer;
                                    "
                                    onerror="this.onerror=null; this.src='<?= BASE_URL ?>/assets/images/no-image.png';">

                            </a>

                        </div>

                        <small class="text-muted">
                            Click the image to view its original size.
                        </small>

                    </div>

                    <div class="col-12">
                        <hr>
                    </div>

                    <!-- ID -->
                    <div class="col-md-6">
                        <label for="view_id" class="form-label fw-semibold">
                            ID
                        </label>

                        <input
                            type="text"
                            id="view_id"
                            class="form-control"
                            readonly>
                    </div>

                    <!-- SERIAL NUMBER -->
                    <div class="col-md-6">
                        <label for="view_serial_number" class="form-label fw-semibold">
                            Serial Number
                        </label>

                        <input
                            type="text"
                            id="view_serial_number"
                            class="form-control"
                            readonly>
                    </div>

                    <!-- ITEM NAME -->
                    <div class="col-md-6">
                        <label for="view_item_name" class="form-label fw-semibold">
                            Item Name
                        </label>

                        <input
                            type="text"
                            id="view_item_name"
                            class="form-control"
                            readonly>
                    </div>

                    <!-- CATEGORY -->
                    <div class="col-md-6">
                        <label for="view_category" class="form-label fw-semibold">
                            Category
                        </label>

                        <input
                            type="text"
                            id="view_category"
                            class="form-control"
                            readonly>
                    </div>

                    <!-- LABORATORY -->
                    <div class="col-md-6">
                        <label for="view_laboratory" class="form-label fw-semibold">
                            Laboratory
                        </label>

                        <input
                            type="text"
                            id="view_laboratory"
                            class="form-control"
                            readonly>
                    </div>

                    <!-- CONDITION -->
                    <div class="col-md-6">
                        <label for="view_status" class="form-label fw-semibold">
                            Condition
                        </label>

                        <input
                            type="text"
                            id="view_status"
                            class="form-control"
                            readonly>
                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">
                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    <i class="fas fa-times me-1"></i>
                    Close
                </button>
            </div>

        </div>
    </div>
</div>