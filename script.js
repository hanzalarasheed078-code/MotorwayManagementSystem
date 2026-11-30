// Small JavaScript helpers for the Motorway Management System.
document.addEventListener('DOMContentLoaded', function () {
    // Ask for confirmation before creating a new e-challan.
    const challanForm = document.querySelector('form input[name="action"][value="create_challan"]');
    if (challanForm) {
        challanForm.form.addEventListener('submit', function (event) {
            const confirmed = confirm('Do you want to generate this e-challan?');
            if (!confirmed) event.preventDefault();
        });
    }

    // Show a simple preview of the selected vehicle photo.
    const photoInput = document.querySelector('input[name="vehicle_photo"]');
    if (photoInput) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                alert('Please select a JPG, PNG or WEBP image.');
                this.value = '';
            }
        });
    }
});
