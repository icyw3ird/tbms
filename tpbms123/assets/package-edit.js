(function () {
    var form = document.getElementById('package-edit-form');
    var message = document.getElementById('package-save-message');
    if (!form || !message || !window.fetch || !window.FormData) return;

    var button = form.querySelector('button[type="submit"]');
    var image = document.getElementById('package-preview');
    var preview = document.getElementById('package-current-image');
    var removeImage = form.querySelector('[name="remove_image"]');
    var file = form.querySelector('[name="package_image"]');

    function showMessage(text, ok) {
        message.textContent = text;
        message.className = ok ? 'alert-success' : 'alert-error';
        message.hidden = false;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (button.disabled) return;
        var data = new FormData(form);
        button.disabled = true;
        button.textContent = 'Saving…';
        message.hidden = true;

        fetch(form.action, {
            method: 'POST',
            body: data,
            headers: { 'Accept': 'application/json' }
        }).then(function (response) {
            return response.json();
        }).then(function (result) {
            showMessage(result.message || 'Could not save the package.', result.ok);
            if (!result.ok) return;
            file.value = '';
            removeImage.checked = false;
            if (result.image_filename) {
                image.src = '../assets/images/packages/' + encodeURIComponent(result.image_filename);
                preview.hidden = false;
            } else {
                image.removeAttribute('src');
                preview.hidden = true;
            }
        }).catch(function () {
            showMessage('Could not confirm the save. Refresh to check before trying again.', false);
        }).finally(function () {
            button.disabled = false;
            button.textContent = 'Save Changes';
        });
    });
})();
