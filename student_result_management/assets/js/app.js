document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-btn').forEach(function (button) {
        button.addEventListener('click', function (event) {
            const confirmed = confirm('Are you sure you want to delete this record?');
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
