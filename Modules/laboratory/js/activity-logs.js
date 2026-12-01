document.addEventListener("DOMContentLoaded", function () {
  console.log("Activity Logs JavaScript loaded.");

  const tableBody = document.getElementById("activityTableBody");

  if (!tableBody) {
    console.error("ERROR: activityTableBody was not found.");
    return;
  }

  if (typeof BASE_URL === "undefined") {
    console.error("ERROR: BASE_URL is not defined.");
    tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger">
                    BASE_URL is not defined.
                </td>
            </tr>
        `;
    return;
  }

  async function loadActivityLogs() {
    console.log("Loading activity logs...");

    const url = `${BASE_URL}/activity-logs/data`;

    console.log("Fetching:", url);

    try {
      const response = await fetch(url, {
        method: "GET",
        headers: {
          Accept: "application/json",
        },
      });

      console.log("HTTP Status:", response.status);

      const responseText = await response.text();

      console.log("Server Response:", responseText);

      if (!response.ok) {
        throw new Error(`HTTP Error: ${response.status}`);
      }

      let result;

      try {
        result = JSON.parse(responseText);
      } catch (error) {
        throw new Error("Server did not return valid JSON.");
      }

      console.log("Parsed Activity Logs:", result);

      if (!Array.isArray(result.data)) {
        throw new Error("Invalid activity log response format.");
      }

      displayActivityLogs(result.data);
    } catch (error) {
      console.error("Activity Logs Error:", error);

      tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger">
                        ${escapeHTML(error.message)}
                    </td>
                </tr>
            `;
    }
  }

  function displayActivityLogs(logs) {
    if (logs.length === 0) {
      tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        No activity records found.
                    </td>
                </tr>
            `;

      return;
    }

    tableBody.innerHTML = logs
      .map((log) => {
        return `
                <tr>
                    <td>
                        <input type="checkbox"
                               class="log-checkbox"
                               value="${Number(log.id)}">
                    </td>

                    <td>
                        <strong>${escapeHTML(log.user_name)}</strong>
                        <br>
                        <small class="text-muted">
                            ${escapeHTML(log.user_role)}
                        </small>
                    </td>

                    <td>${escapeHTML(log.module)}</td>

                    <td>
                        <span class="badge bg-primary">
                            ${escapeHTML(log.action)}
                        </span>
                    </td>

                    <td>${escapeHTML(log.ip_address || "N/A")}</td>

                    <td>${escapeHTML(log.created_at)}</td>

                    <td class="text-center">
                        <button type="button"
                                class="btn btn-sm btn-outline-primary view-log"
                                data-id="${Number(log.id)}">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>
            `;
      })
      .join("");

    console.log(`${logs.length} activity records displayed.`);
  }

  function escapeHTML(value) {
    const element = document.createElement("div");

    element.textContent = value ?? "";

    return element.innerHTML;
  }

  loadActivityLogs();
});
