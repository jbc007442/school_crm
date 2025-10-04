// ===============================
// Teacher Form JS
// ===============================

// Toggle Gender Dropdown
function toggleGenderDropdown() {
    const dropdown = document.getElementById("genderDropdown");
    dropdown.classList.toggle("hidden");
}

// Select Gender Option
function selectGender(value) {
    document.getElementById("genderInput").value = value;
    document.getElementById("gender").value = value;
    document.getElementById("genderDropdown").classList.add("hidden");
}

// Close dropdown if clicked outside
window.addEventListener("click", function (e) {
    const genderInput = document.getElementById("genderInput");
    const dropdown = document.getElementById("genderDropdown");

    if (!genderInput.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.add("hidden");
    }
});

// ===============================
// Image Upload Validation
// ===============================
document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.getElementById("teacherImage");

    if (fileInput) {
        fileInput.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                // Validate file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert("File size must be less than 2MB!");
                    this.value = ""; // reset
                    return;
                }

                // Validate file type
                const validTypes = ["image/jpeg", "image/png", "image/jpg"];
                if (!validTypes.includes(file.type)) {
                    alert("Only JPG and PNG images are allowed!");
                    this.value = "";
                    return;
                }
            }
        });
    }
});
