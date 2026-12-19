const profileForm = document.getElementById("profileForm");

if (profileForm) {
    const profileFields = profileForm.querySelectorAll("[data-profile-field]");
    const editButton = document.getElementById("editProfileButton");
    const cancelButton = document.getElementById("cancelProfileEditButton");
    const saveButton = document.getElementById("saveProfileButton");
    const title = document.getElementById("profileFormTitle");
    let hasChanges = false;

    function setEditing(editing) {
        profileFields.forEach(function(field) {
            field.readOnly = !editing;
        });
        editButton.hidden = editing;
        cancelButton.hidden = !editing;
        saveButton.hidden = !editing;
        title.textContent = editing ? "Edit your profile" : "My Profile";
    }

    profileFields.forEach(function(field) {
        field.addEventListener("input", function() {
            hasChanges = true;
        });
        field.addEventListener("change", function() {
            hasChanges = true;
        });
    });

    editButton.addEventListener("click", function() {
        setEditing(true);
        profileFields[0].focus();
    });

    cancelButton.addEventListener("click", function() {
        if (hasChanges && !window.confirm("Discard your unsaved changes?")) {
            return;
        }
        window.location.reload();
    });

    setEditing(profileForm.dataset.editing === "true");

    const deleteAccountError = document.getElementById("deleteAccountError");
    if (deleteAccountError) {
        deleteAccountError.focus({ preventScroll: true });
        deleteAccountError.scrollIntoView({ behavior: "smooth", block: "center" });
    }
}
