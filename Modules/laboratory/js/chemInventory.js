// notification

const dismissToast = (toast) => {
  let hideTimer;

  function dismiss() {
    clearTimeout(hideTimer);

    if (toast.classList.contains("hiding")) return;

    toast.classList.add("hiding");

    setTimeout(() => toast.remove(), 500);
  }

  const closeButton = toast.querySelector(".toast-close");

  if (closeButton) {
    closeButton.addEventListener("click", dismiss);
  }

  hideTimer = setTimeout(dismiss, 5000);
};

document.querySelectorAll(".custom-toast").forEach(dismissToast);


function setupImagePreview(inputId, previewId) {
  const imageInput = document.getElementById(inputId);
  const imagePreview = document.getElementById(previewId);

  if (!imageInput || !imagePreview) return;

  imageInput.addEventListener("change", function () {
    const file = this.files[0];

    if (!file) {
      imagePreview.src = "";
      imagePreview.classList.add("d-none");
      return;
    }

    // Allowed image formats
    const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

    if (!allowedTypes.includes(file.type)) {
      alert("Only JPG, PNG, and WEBP images are allowed.");

      this.value = "";
      imagePreview.src = "";
      imagePreview.classList.add("d-none");

      return;
    }

    // Maximum 5MB
    if (file.size > 5 * 1024 * 1024) {
      alert("Image size must not exceed 5MB.");

      this.value = "";
      imagePreview.src = "";
      imagePreview.classList.add("d-none");

      return;
    }

    const reader = new FileReader();

    reader.onload = function (e) {
      imagePreview.src = e.target.result;
      imagePreview.classList.remove("d-none");
    };

    reader.onerror = function () {
      alert("Unable to preview the selected image.");
    };

    reader.readAsDataURL(file);
  });
}


document.addEventListener("DOMContentLoaded", function () {

  // ADD INVENTORY IMAGE PREVIEW
  setupImagePreview("item_image", "imagePreview");

  // EDIT INVENTORY IMAGE PREVIEW
  setupImagePreview("edit_item_image", "edit_item_image_preview");

});


document.addEventListener("click", function (e) {
  const editBtn = e.target.closest(".editBtn");

  if (editBtn) {
    e.preventDefault();

    const id = editBtn.dataset.id;

    fetch(`${BASE_URL}/chemestry-inventory/view/${id}`)
      .then((response) => {
        if (!response.ok) {
          throw new Error("Failed to fetch inventory item.");
        }

        return response.json();
      })
      .then((data) => {

        if (!data || !data.id) {
          throw new Error("Inventory item not found.");
        }

        document.getElementById("edit_id").value = data.id;

        document.getElementById("edit_serial_number").value =
          data.serial_number ?? "";

        document.getElementById("edit_item_name").value =
          data.item_name ?? "";

        document.getElementById("edit_category").value =
          data.category ?? "";

        document.getElementById("edit_laboratory").value =
          data.laboratory ?? "Chemistry Laboratory";

        document.getElementById("edit_status").value =
          data.status ?? "working";


        // display current inventory image

        const editImagePreview = document.getElementById(
          "edit_item_image_preview"
        );

        const editImageInput = document.getElementById("edit_item_image");

        if (editImageInput) {
          editImageInput.value = "";
        }

        const defaultImage =
          `${BASE_URL}/assets/images/no-image.png`;

        if (editImagePreview) {

          editImagePreview.src = data.image_path
            ? `${BASE_URL}/${data.image_path.replace(/^\/+/, "")}`
            : defaultImage;

          editImagePreview.classList.remove("d-none");

          editImagePreview.onerror = function () {
            this.onerror = null;
            this.src = defaultImage;
          };

        }

// show edit modal

        const modalElement = document.getElementById(
          "chemistryEditInventoryModal"
        );

        bootstrap.Modal.getOrCreateInstance(modalElement).show();

      })
      .catch((error) => {

        console.error("Edit error:", error);

        alert("Unable to load the inventory item. Please try again.");

      });

    return;
  }


// view incentory item

  const viewBtn = e.target.closest(".viewBtn");

  if (viewBtn) {
    e.preventDefault();

    const id = viewBtn.dataset.id;

    fetch(`${BASE_URL}/chemestry-inventory/view/${id}`)
      .then(async (response) => {

        const responseText = await response.text();

        console.log("HTTP Status:", response.status);
        console.log("Server Response:", responseText);

        if (!response.ok) {
          throw new Error(`HTTP Error: ${response.status}`);
        }

        try {
          return JSON.parse(responseText);
        } catch (error) {

          console.error("Invalid JSON:", responseText);

          throw new Error("Server did not return valid JSON.");

        }

      })
      .then((data) => {

        console.log("Inventory Data:", data);

        if (!data || !data.id) {
          throw new Error("Inventory item not found.");
        }

        document.getElementById("view_id").value = data.id ?? "";

        document.getElementById("view_serial_number").value =
          data.serial_number ?? "";

        document.getElementById("view_item_name").value =
          data.item_name ?? "";

        document.getElementById("view_category").value =
          data.category ?? "";

        document.getElementById("view_laboratory").value =
          data.laboratory ?? "";

        document.getElementById("view_status").value =
          data.status ?? "";

// display image

        const defaultImage =
          `${BASE_URL}/assets/images/no-image.png`;

        const imageUrl = data.image_path
          ? `${BASE_URL}/${data.image_path.replace(/^\/+/, "")}`
          : defaultImage;

        const viewImage = document.getElementById("view_item_image");

        const viewImageLink = document.getElementById(
          "view_item_image_link"
        );

        if (viewImage && viewImageLink) {

          viewImage.src = imageUrl;

          viewImageLink.href = imageUrl;

          viewImage.onerror = function () {
            this.onerror = null;

            this.src = defaultImage;

            viewImageLink.href = defaultImage;
          };

        }

        const modalElement = document.getElementById(
          "chemistryViewInventoryModal"
        );

        bootstrap.Modal.getOrCreateInstance(modalElement).show();

      })
      .catch((error) => {

        console.error("View Inventory Error:", error);

        alert("Unable to load inventory: " + error.message);

      });

    return;
  }

  // DEACTIVATE / ARCHIVE INVENTORY ITEM
  const deactivateBtn = e.target.closest(".deactivateBtn");

  if (deactivateBtn) {
    e.preventDefault();

    const id = deactivateBtn.dataset.id;

    if (
      confirm("Are you sure you want to deactivate this inventory item?")
    ) {
      window.location.href =
        `${BASE_URL}/chemestry-inventory/deactivate/${id}`;
    }

    return;
  }

});
