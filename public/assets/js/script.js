// Custom JS for Clinic Project

document.addEventListener("DOMContentLoaded", function () {
    console.log("Clinic Project JS loaded ✅");

    // Smooth scroll for navigation links
    document.querySelectorAll("header nav a, footer a").forEach(link => {
        link.addEventListener("click", function (e) {
            if (this.getAttribute("href").startsWith("#")) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    target.scrollIntoView({ behavior: "smooth" });
                }
            }
        });
    });

    // Responsive table: highlight row on hover
    document.querySelectorAll("table.table tbody tr").forEach(row => {
        row.addEventListener("mouseenter", () => row.classList.add("table-active"));
        row.addEventListener("mouseleave", () => row.classList.remove("table-active"));
    });

    // Confirm before deleting a user
    document.querySelectorAll("form[action='/users/delete']").forEach(form => {
        form.addEventListener("submit", function (e) {
            if (!confirm("Are you sure you want to delete this user?")) {
                e.preventDefault();
            }
        });
    });
});

// Edit User Modal helper (already used in your view)
function editUser(id, name, email) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    editModal.show();
}
