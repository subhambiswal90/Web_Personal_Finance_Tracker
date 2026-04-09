function previewPhoto() {
    const input = document.getElementById("photoInput");
    const preview = document.getElementById("profilePreview");

    if (input.files.length > 0) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.getElementById("profileForm").addEventListener("submit", function (e) {
    const newPass = document.getElementById("newpass").value;
    const confPass = document.getElementById("confpass").value;

    if (newPass !== confPass) {
        alert("New password and confirm password must match!");
        e.preventDefault();
    }
});
