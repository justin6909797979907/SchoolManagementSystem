document.addEventListener("DOMContentLoaded", function () {
  //    create user form
  const createUserForm = document.getElementById("createUserForm");

  if (createUserForm) {
    createUserForm.addEventListener("submit", function (event) {
      const password = document.getElementById("create_password").value;
      const confirmPassword = document.getElementById(
        "create_confirm_password",
      ).value;

      if (password !== confirmPassword) {
        event.preventDefault();
        alert("Passwords do not match.");
        return;
      }

      if (password.length < 8) {
        event.preventDefault();
        alert("Password must contain at least 8 characters.");
      }
    });
  }

  // edit user modal
  const editUserForm = document.getElementById("editUserForm");
  const editUserModal = document.getElementById("editUserModal");

  if (editUserForm && editUserModal) {
    document.addEventListener("click", function (event) {
      const button = event.target.closest(".editUserBtn");

      if (!button) return;

      const id = button.dataset.id;

      if (!id) {
        alert("Unable to identify the selected user.");
        return;
      }

      document.getElementById("edit_user_id").value = id;
      document.getElementById("edit_employee_id").value =
        button.dataset.employeeId || "";
      document.getElementById("edit_full_name").value =
        button.dataset.fullName || "";
      document.getElementById("edit_username").value =
        button.dataset.username || "";
      document.getElementById("edit_email").value = button.dataset.email || "";
      document.getElementById("edit_role").value =
        button.dataset.role || "regular_user";
      // Clear password fields every time the modal opens.
      document.getElementById("edit_password").value = "";
      document.getElementById("edit_confirm_password").value = "";
      // Set the correct update URL.
      editUserForm.action = `${BASE_URL}/users/update/${encodeURIComponent(id)}`;

      // Display modal.
      bootstrap.Modal.getOrCreateInstance(editUserModal).show();
    });

    // Validate edit form.
    editUserForm.addEventListener("submit", function (event) {
      const password = document.getElementById("edit_password").value;

      const confirmPassword = document.getElementById(
        "edit_confirm_password",
      ).value;

      if (password !== confirmPassword) {
        event.preventDefault();
        alert("The new passwords do not match.");
        return;
      }

      if (password !== "" && password.length < 8) {
        event.preventDefault();
        alert("New password must contain at least 8 characters.");
      }
    });
  }
});

// VIEW USER MODAL
$(document).on("click", ".viewUserBtn", function () {
  const button = $(this);

  $("#view_employee_id").val(button.data("employee-id") || "N/A");
  $("#view_full_name").val(button.data("full-name") || "N/A");
  $("#view_username").val(button.data("username") || "N/A");
  $("#view_email").val(button.data("email") || "N/A");

  let role = button.data("role");

  $("#view_role").val(
    role === "administrator" ? "Administrator" : "Regular User",
  );

  $("#view_status").val(button.data("status") || "N/A");
  $("#view_last_login").val(button.data("last-login") || "Never");
  $("#view_created_at").val(button.data("created-at") || "N/A");

  const modal = bootstrap.Modal.getOrCreateInstance(
    document.getElementById("viewUserModal"),
  );

  modal.show();
});
