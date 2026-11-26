// LeadFlow - Frontend and Backend Integration

const API_URL = "api/";

// Load leads when dashboard opens
document.addEventListener("DOMContentLoaded", function () {
    loadLeads();

    document.getElementById("leadForm").addEventListener("submit", addLead);

    document.getElementById("searchInput").addEventListener("input", loadLeads);

    document.getElementById("statusFilter").addEventListener("change", loadLeads);
});


// Safely display text received from the database
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function (character) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[character];
    });
}


// Fetch and display leads
async function loadLeads() {

    const search = document.getElementById("searchInput").value;
    const status = document.getElementById("statusFilter").value;

    const params = new URLSearchParams();

    if (search) params.append("search", search);
    if (status) params.append("status", status);

    const tableBody = document.getElementById("leadsTableBody");

    try {

        const response = await fetch(API_URL + "get_leads.php?" + params.toString(), {
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to load leads");
        }

        const leads = result.leads;

        updateStatistics(result.stats);

        if (leads.length === 0) {
            tableBody.innerHTML =
                '<tr><td colspan="7">No leads found.</td></tr>';
            return;
        }

        
tableBody.innerHTML = leads.map(function (lead) {

    const statusClass = {
        "New": "status-new",
        "Contacted": "status-contacted",
        "Interested": "status-interested",
        "Converted": "status-converted",
        "Lost": "status-lost"
    };

    return `
        <tr>
            <td><strong>${escapeHTML(lead.full_name)}</strong></td>
            <td>${escapeHTML(lead.email)}</td>
            <td>${escapeHTML(lead.phone)}</td>
            <td>${escapeHTML(lead.company_name || "-")}</td>
            <td>${escapeHTML(lead.lead_source)}</td>

            <td>
                <span class="status-badge ${statusClass[lead.lead_status] || ""}">
                    ${escapeHTML(lead.lead_status)}
                </span>
            </td>

            <td>
                <button type="button" onclick="editLead(${Number(lead.id)})">
                    Edit
                </button>

                <button type="button" onclick="deleteLead(${Number(lead.id)})">
                    Delete
                </button>
            </td>
        </tr>
    `;

}).join("");


    } catch (error) {

        tableBody.innerHTML =
            `<tr><td colspan="7">${escapeHTML(error.message)}</td></tr>`;

        console.error("Load leads error:", error);

    }
}


// Update dashboard statistics
function updateStatistics(stats) {

    document.getElementById("totalLeads").textContent =
        stats.total || 0;

    document.getElementById("newLeads").textContent =
        stats.new_leads || 0;

    document.getElementById("contactedLeads").textContent =
        stats.contacted_leads || 0;

    document.getElementById("convertedLeads").textContent =
        stats.converted_leads || 0;

}

// Add a new lead
async function addLead(event) {

    event.preventDefault();

    const message = document.getElementById("formMessage");

    const leadData = {
        full_name: document.getElementById("full_name").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim(),
        company_name: document.getElementById("company_name").value.trim(),
        lead_source: document.getElementById("lead_source").value,
        lead_status: document.getElementById("lead_status").value
    };

    try {

        const response = await fetch(API_URL + "add_lead.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(leadData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to add lead");
        }

        message.textContent = "Lead added successfully!";
        message.style.color = "green";

        document.getElementById("leadForm").reset();

        loadLeads();

    } catch (error) {

        message.textContent = error.message;
        message.style.color = "red";

        console.error("Add lead error:", error);

    }

}

// Edit Lead
async function editLead(id) {

    try {

        const response = await fetch(API_URL + "get_leads.php", {
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to load lead");
        }

        const lead = result.leads.find(item => Number(item.id) === Number(id));

        if (!lead) {
            alert("Lead not found");
            return;
        }

        document.getElementById("edit_id").value = lead.id;
        document.getElementById("edit_name").value = lead.full_name;
        document.getElementById("edit_email").value = lead.email;
        document.getElementById("edit_phone").value = lead.phone;
        document.getElementById("edit_company").value = lead.company_name || "";
        document.getElementById("edit_source").value = lead.lead_source;
        document.getElementById("edit_status").value = lead.lead_status;

        document.getElementById("editSection").style.display = "block";

        document.getElementById("editSection").scrollIntoView({
            behavior: "smooth"
        });

    } catch (error) {
        alert(error.message);
    }

}

// Save Edited Lead
document.getElementById("editLeadForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const leadData = {
        id: document.getElementById("edit_id").value,
        full_name: document.getElementById("edit_name").value.trim(),
        email: document.getElementById("edit_email").value.trim(),
        phone: document.getElementById("edit_phone").value.trim(),
        company_name: document.getElementById("edit_company").value.trim(),
        lead_source: document.getElementById("edit_source").value,
        lead_status: document.getElementById("edit_status").value
    };

    try {

        const response = await fetch(API_URL + "update_lead.php", {
            method: "PUT",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(leadData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to update lead");
        }

        document.getElementById("editMessage").textContent =
            "Lead updated successfully!";

        document.getElementById("editMessage").style.color = "green";

        document.getElementById("editSection").style.display = "none";

        loadLeads();

    } catch (error) {

        document.getElementById("editMessage").textContent = error.message;
        document.getElementById("editMessage").style.color = "red";

    }

});


// Close Edit Form
function closeEditForm() {
    document.getElementById("editSection").style.display = "none";
}

// Delete Lead
async function deleteLead(id) {

    const confirmDelete = confirm(
        "Are you sure you want to delete this lead?"
    );

    if (!confirmDelete) {
        return;
    }

    try {

        const response = await fetch(
            API_URL + "delete_lead.php?id=" + encodeURIComponent(id),
            {
                method: "DELETE",
                credentials: "same-origin"
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error || "Unable to delete lead");
        }

        alert("Lead deleted successfully!");

        loadLeads();

    } catch (error) {

        alert(error.message);

    }

}
