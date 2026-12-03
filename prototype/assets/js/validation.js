// client-side validation for login and register forms
document.addEventListener('DOMContentLoaded', function () {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function setFieldError(input, errorId, message) {
        const errorEl = document.getElementById(errorId);
        if (input) {
            input.classList.add('input-error');
        }
        if (errorEl) {
            errorEl.textContent = message;
        }
    }

    function clearFormErrors(form) {
        form.querySelectorAll('span.error-msg').forEach(function (span) {
            span.textContent = '';
        });
        form.querySelectorAll('.input-error').forEach(function (field) {
            field.classList.remove('input-error');
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            clearFormErrors(registerForm);
            let valid = true;

            const username = document.getElementById('username');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const regCode = document.getElementById('reg_code');
            const role = document.getElementById('role_id');

            if (!username.value.trim()) {
                setFieldError(username, 'usernameError', 'Username is required.');
                valid = false;
            }

            if (!emailPattern.test(email.value.trim())) {
                setFieldError(email, 'emailError', 'Please enter a valid email address.');
                valid = false;
            }

            if (password.value.length < 8) {
                setFieldError(password, 'passwordError', 'Password must be at least 8 characters long.');
                valid = false;
            }

            if (!regCode.value.trim()) {
                setFieldError(regCode, 'regCodeError', 'Registration code is required.');
                valid = false;
            }

            if (!role.value.trim()) {
                setFieldError(role, 'roleError', 'Please select a role.');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            clearFormErrors(loginForm);
            let valid = true;

            const email = document.getElementById('email');
            const password = document.getElementById('password');

            if (!emailPattern.test(email.value.trim())) {
                setFieldError(email, 'emailError', 'Please enter a valid email address.');
                valid = false;
            }

            if (!password.value) {
                setFieldError(password, 'passwordError', 'Password is required.');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    }
});
