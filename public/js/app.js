(function () {
    'use strict';

    const toastElement = document.getElementById('demoToast');
    let toastInstance = null;

    function showDemoMessage(message) {
        const messageElement = document.getElementById('demoToastMessage');
        if (messageElement) messageElement.textContent = message;
        if (toastElement && window.bootstrap) {
            toastInstance = toastInstance || bootstrap.Toast.getOrCreateInstance(toastElement);
            toastInstance.show();
        }
    }

    document.querySelectorAll('.navbar-collapse .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            const nav = document.querySelector('.navbar-collapse');
            if (nav && nav.classList.contains('show') && window.bootstrap) {
                bootstrap.Collapse.getOrCreateInstance(nav).hide();
            }
        });
    });

    document.querySelectorAll('[data-demo-message]').forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            showDemoMessage(trigger.dataset.demoMessage);
        });
    });

    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.passwordTarget);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            button.innerHTML = '<i class="bi ' + (isPassword ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
        });
    });

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loginForm.classList.add('was-validated');
            if (loginForm.checkValidity()) {
                const role = loginForm.querySelector('input[name="role"]:checked');
                showDemoMessage('Demo login successful for ' + (role ? role.value : 'selected role') + '. No account was created.');
            }
        });
    }

    const registerForm = document.getElementById('registerForm');
    const registrationDocument = document.getElementById('registrationDocument');
    const uploadTitle = document.getElementById('uploadTitle');
    const uploadDetail = document.getElementById('uploadDetail');

    if (registrationDocument) {
        registrationDocument.addEventListener('change', function () {
            if (registrationDocument.files.length) {
                const file = registrationDocument.files[0];
                uploadTitle.textContent = file.name;
                uploadDetail.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB - ready for demonstration';
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const password = document.getElementById('registerPassword');
            const confirm = document.getElementById('confirmPassword');
            const passwordsMatch = password.value === confirm.value && confirm.value.length > 0;
            confirm.setCustomValidity(passwordsMatch ? '' : 'Passwords must match');
            registerForm.classList.add('was-validated');
            if (registerForm.checkValidity()) {
                showDemoMessage('Registration submitted for demonstration. No data was sent or saved.');
                registerForm.reset();
                registerForm.classList.remove('was-validated');
                if (uploadTitle) uploadTitle.textContent = 'Choose a document or drag it here';
                if (uploadDetail) uploadDetail.textContent = 'PDF, JPG or PNG, up to 10 MB';
            }
        });
    }

    document.querySelectorAll('form input').forEach(function (input) {
        input.addEventListener('input', function () {
            if (input.id === 'confirmPassword') input.setCustomValidity('');
        });
    });
})();
