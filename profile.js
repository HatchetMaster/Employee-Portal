document.addEventListener('DOMContentLoaded', function () {
    var editBtn = document.getElementById('editBtn');
    var cancelBtn = document.getElementById('cancelBtn');
    var viewBlock = document.getElementById('viewProfile');
    var editBlock = document.getElementById('editProfile');

    if (editBtn) {
        editBtn.addEventListener('click', function () {
            viewBlock.style.display = 'none';
            editBlock.style.display = 'block';
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            editBlock.style.display = 'none';
            viewBlock.style.display = 'block';
        });
    }
});
